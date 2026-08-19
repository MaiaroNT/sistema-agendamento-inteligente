<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Mailer;
use RuntimeException;
use Throwable;

class Offer
{
    private const EXPIRATION_MINUTES = 15;

    public static function all(): array
    {
        self::expirePending();

        $sql = "
            SELECT o.*, p.nome AS paciente, p.telefone, p.email,
                GREATEST(TIMESTAMPDIFF(SECOND, NOW(), o.expira_em), 0) AS segundos_restantes,
                e.nome AS especialidade, ag.data_consulta, ag.hora_inicio, m.nome AS medico
            FROM ofertas_vaga o
            LEFT JOIN fila_espera f ON f.id = o.fila_espera_id
            INNER JOIN pacientes p ON p.id = COALESCE(o.paciente_id, f.paciente_id)
            INNER JOIN agendas ag ON ag.id = o.agenda_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            ORDER BY o.criado_em DESC
        ";

        return Database::connection()->query($sql)->fetchAll();
    }

    public static function processSchedule(int $scheduleId, bool $expireFirst = true): array
    {
        if ($expireFirst) {
            self::expirePending(true, $scheduleId);
        }

        Waitlist::expireDeadlines();

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $scheduleStatement = $pdo->prepare('SELECT * FROM agendas WHERE id = :id AND status = :status FOR UPDATE');
            $scheduleStatement->execute([
                'id' => $scheduleId,
                'status' => 'disponivel',
            ]);
            $schedule = $scheduleStatement->fetch();

            if (!$schedule) {
                throw new RuntimeException('Horário indisponível para oferta.');
            }

            self::ensureNoPendingOffer($pdo, $scheduleId);

            $candidate = self::findWaitlistCandidate($pdo, $schedule);

            if ($candidate) {
                $offerId = self::createOffer(
                    $pdo,
                    'fila_espera',
                    $scheduleId,
                    (int) $candidate['paciente_id'],
                    (int) $candidate['id'],
                    null,
                    self::buildMessage('fila_espera', $candidate['paciente'], $schedule)
                );

                $pdo->prepare("UPDATE fila_espera SET status = 'ofertado' WHERE id = :id")->execute(['id' => $candidate['id']]);
                $pdo->commit();

                $offer = self::find($offerId);
                self::sendOfferEmail($offer);

                return $offer;
            }

            $candidate = self::findAnticipationCandidate($pdo, $schedule);

            if (!$candidate) {
                throw new RuntimeException('Nenhum paciente compatível encontrado na fila ou na agenda futura.');
            }

            $offerId = self::createOffer(
                $pdo,
                'antecipacao',
                $scheduleId,
                (int) $candidate['paciente_id'],
                null,
                (int) $candidate['agendamento_id'],
                self::buildMessage('antecipacao', $candidate['paciente'], $schedule, $candidate)
            );

            $pdo->commit();

            $offer = self::find($offerId);
            self::sendOfferEmail($offer);

            return $offer;
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function hasPendingForSchedule(int $scheduleId): bool
    {
        self::expirePending();

        $statement = Database::connection()->prepare("
            SELECT COUNT(*)
            FROM ofertas_vaga
            WHERE agenda_id = :agenda_id AND status = 'pendente'
        ");
        $statement->execute(['agenda_id' => $scheduleId]);

        return (int) $statement->fetchColumn() > 0;
    }

    public static function find(int $id): array
    {
        $statement = Database::connection()->prepare(self::detailSql('o.id = :id'));
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: [];
    }

    public static function findByToken(string $token): ?array
    {
        self::expirePending();

        $statement = Database::connection()->prepare(self::detailSql('o.token = :token'));
        $statement->execute(['token' => $token]);
        $offer = $statement->fetch();

        return $offer ?: null;
    }

    public static function accept(string $token): void
    {
        self::expirePending();

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $offer = self::lockOfferByToken($pdo, $token);

            if (!$offer || $offer['status'] !== 'pendente') {
                throw new RuntimeException('Oferta indisponível.');
            }

            $scheduleStatement = $pdo->prepare("SELECT * FROM agendas WHERE id = :id FOR UPDATE");
            $scheduleStatement->execute(['id' => $offer['agenda_id']]);
            $schedule = $scheduleStatement->fetch();

            if (!$schedule || $schedule['status'] !== 'disponivel') {
                throw new RuntimeException('A vaga já não está disponível.');
            }

            if ($offer['tipo'] === 'antecipacao') {
                self::acceptAnticipation($pdo, $offer);
            } else {
                self::acceptWaitlistOffer($pdo, $offer);
            }

            $pdo->prepare("UPDATE ofertas_vaga SET status = 'aceita', respondida_em = NOW() WHERE id = :id")->execute(['id' => $offer['id']]);
            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function refuse(string $token): void
    {
        self::expirePending();

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $offer = self::lockOfferByToken($pdo, $token);

            if (!$offer || $offer['status'] !== 'pendente') {
                throw new RuntimeException('Oferta indisponível.');
            }

            $pdo->prepare("UPDATE ofertas_vaga SET status = 'recusada', respondida_em = NOW() WHERE id = :id")->execute(['id' => $offer['id']]);
            $scheduleId = (int) $offer['agenda_id'];

            if ($offer['tipo'] === 'fila_espera' && $offer['fila_espera_id']) {
                $pdo->prepare("UPDATE fila_espera SET status = 'aguardando' WHERE id = :id")->execute(['id' => $offer['fila_espera_id']]);
            }

            $pdo->commit();
            self::tryProcessReplacement($scheduleId);
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function expirePending(bool $autoReplace = true, ?int $skipScheduleId = null): void
    {
        $pdo = Database::connection();

        $offers = $pdo->query("
            SELECT id, tipo, fila_espera_id, agenda_id
            FROM ofertas_vaga
            WHERE status = 'pendente' AND expira_em < NOW()
        ")->fetchAll();

        $scheduleIds = [];

        foreach ($offers as $offer) {
            $pdo->prepare("UPDATE ofertas_vaga SET status = 'expirada' WHERE id = :id")->execute(['id' => $offer['id']]);
            $scheduleIds[] = (int) $offer['agenda_id'];

            if ($offer['tipo'] === 'fila_espera' && $offer['fila_espera_id']) {
                $pdo->prepare("UPDATE fila_espera SET status = 'aguardando' WHERE id = :id AND status = 'ofertado'")->execute(['id' => $offer['fila_espera_id']]);
            }
        }

        if (!$autoReplace) {
            return;
        }

        foreach (array_unique($scheduleIds) as $scheduleId) {
            if ($skipScheduleId !== null && $scheduleId === $skipScheduleId) {
                continue;
            }

            self::tryProcessReplacement($scheduleId);
        }
    }

    private static function tryProcessReplacement(int $scheduleId): void
    {
        try {
            self::processSchedule($scheduleId, false);
        } catch (Throwable) {
            // Sem paciente compatível ou vaga indisponível; a equipe pode acompanhar pelo painel.
        }
    }

    private static function ensureNoPendingOffer(\PDO $pdo, int $scheduleId): void
    {
        $pendingStatement = $pdo->prepare("
            SELECT o.*, p.nome AS paciente
            FROM ofertas_vaga o
            LEFT JOIN fila_espera f ON f.id = o.fila_espera_id
            INNER JOIN pacientes p ON p.id = COALESCE(o.paciente_id, f.paciente_id)
            WHERE o.agenda_id = :agenda_id AND o.status = 'pendente'
            ORDER BY o.criado_em DESC
            LIMIT 1
        ");
        $pendingStatement->execute(['agenda_id' => $scheduleId]);
        $pendingOffer = $pendingStatement->fetch();

        if ($pendingOffer) {
            throw new RuntimeException(
                'Já existe uma oferta pendente para ' . $pendingOffer['paciente'] .
                ', enviada em ' . date('d/m/Y H:i', strtotime($pendingOffer['criado_em'])) .
                '. Aguarde até ' . date('d/m/Y H:i', strtotime($pendingOffer['expira_em'])) .
                ' ou a recusa do paciente para chamar o próximo.'
            );
        }
    }

    private static function findWaitlistCandidate(\PDO $pdo, array $schedule): ?array
    {
        $candidateStatement = $pdo->prepare("
            SELECT f.id, f.paciente_id, p.nome AS paciente
            FROM fila_espera f
            INNER JOIN pacientes p ON p.id = f.paciente_id
            WHERE f.status = 'aguardando'
              AND f.especialidade_id = :especialidade_id
              AND f.data_desejada <= :data_consulta_inicio
              AND (f.data_limite IS NULL OR f.data_limite >= :data_consulta_limite)
              AND (f.hora_inicio IS NULL OR f.hora_inicio <= :hora_inicio_min)
              AND (f.hora_fim IS NULL OR f.hora_fim >= :hora_inicio_max)
              AND (
                    f.medico_id = :medico_id
                    OR f.medico_id IS NULL
                    OR f.aceita_outro_medico = 1
              )
              AND NOT EXISTS (
                    SELECT 1
                    FROM ofertas_vaga o_same
                    WHERE o_same.fila_espera_id = f.id
                      AND o_same.agenda_id = :agenda_id
                      AND o_same.status IN ('pendente', 'recusada', 'expirada')
              )
            ORDER BY p.preferencial DESC, f.prioridade_manual DESC, f.criado_em ASC
            LIMIT 1
            FOR UPDATE
        ");
        $candidateStatement->execute([
            'agenda_id' => $schedule['id'],
            'especialidade_id' => $schedule['especialidade_id'],
            'data_consulta_inicio' => $schedule['data_consulta'],
            'data_consulta_limite' => $schedule['data_consulta'],
            'hora_inicio_min' => $schedule['hora_inicio'],
            'hora_inicio_max' => $schedule['hora_inicio'],
            'medico_id' => $schedule['medico_id'],
        ]);
        $candidate = $candidateStatement->fetch();

        return $candidate ?: null;
    }

    private static function findAnticipationCandidate(\PDO $pdo, array $schedule): ?array
    {
        $candidateStatement = $pdo->prepare("
            SELECT a.id AS agendamento_id, a.paciente_id, p.nome AS paciente,
                ag.data_consulta AS data_original, ag.hora_inicio AS hora_original
            FROM agendamentos a
            INNER JOIN agendas ag ON ag.id = a.agenda_id
            INNER JOIN pacientes p ON p.id = a.paciente_id
            WHERE a.status = 'agendado'
              AND ag.status = 'agendado'
              AND ag.data_consulta > :data_consulta
              AND ag.especialidade_id = :especialidade_id
              AND ag.medico_id = :medico_id
              AND NOT EXISTS (
                    SELECT 1
                    FROM ofertas_vaga o
                    WHERE o.agendamento_origem_id = a.id
                      AND o.agenda_id = :agenda_id
                      AND o.status IN ('pendente', 'recusada', 'expirada')
              )
            ORDER BY ag.data_consulta ASC, ag.hora_inicio ASC, p.preferencial DESC, a.criado_em ASC
            LIMIT 1
            FOR UPDATE
        ");
        $candidateStatement->execute([
            'agenda_id' => $schedule['id'],
            'data_consulta' => $schedule['data_consulta'],
            'especialidade_id' => $schedule['especialidade_id'],
            'medico_id' => $schedule['medico_id'],
        ]);
        $candidate = $candidateStatement->fetch();

        return $candidate ?: null;
    }

    private static function createOffer(
        \PDO $pdo,
        string $type,
        int $scheduleId,
        int $patientId,
        ?int $waitlistId,
        ?int $sourceAppointmentId,
        string $message
    ): int {
        $token = bin2hex(random_bytes(32));

        $pdo->prepare("
            INSERT INTO ofertas_vaga
                (tipo, fila_espera_id, paciente_id, agenda_id, agendamento_origem_id, token, status, expira_em, mensagem_simulada)
            VALUES
                (:tipo, :fila_espera_id, :paciente_id, :agenda_id, :agendamento_origem_id, :token, 'pendente', DATE_ADD(NOW(), INTERVAL " . self::EXPIRATION_MINUTES . " MINUTE), :mensagem_simulada)
        ")->execute([
            'tipo' => $type,
            'fila_espera_id' => $waitlistId,
            'paciente_id' => $patientId,
            'agenda_id' => $scheduleId,
            'agendamento_origem_id' => $sourceAppointmentId,
            'token' => $token,
            'mensagem_simulada' => $message . "\n\nLink: /oferta?token=" . $token,
        ]);

        return (int) $pdo->lastInsertId();
    }

    private static function buildMessage(string $type, string $patientName, array $schedule, ?array $source = null): string
    {
        $date = date('d/m/Y', strtotime($schedule['data_consulta']));
        $time = substr($schedule['hora_inicio'], 0, 5);

        if ($type === 'antecipacao' && $source) {
            $originalDate = date('d/m/Y', strtotime($source['data_original']));
            $originalTime = substr($source['hora_original'], 0, 5);

            return "Olá {$patientName}, surgiu uma vaga para antecipar sua consulta de {$originalDate} às {$originalTime} para {$date} às {$time}. Você tem " . self::EXPIRATION_MINUTES . " minutos para aceitar ou recusar.";
        }

        return "Olá {$patientName}, surgiu uma vaga compatível com sua solicitação na fila de espera para {$date} às {$time}. Você tem " . self::EXPIRATION_MINUTES . " minutos para aceitar ou recusar.";
    }

    private static function sendOfferEmail(array $offer): void
    {
        if (!Mailer::isEnabled() || empty($offer['email'])) {
            return;
        }

        $link = Mailer::appUrl('oferta?token=' . urlencode($offer['token']));
        $subject = 'FilaClin: surgiu uma vaga para consulta';
        $body = self::emailBody($offer, $link);

        try {
            Mailer::send($offer['email'], $subject, $body);
            SystemLog::record(null, 'email_oferta_enviado', 'E-mail de oferta enviado para ' . $offer['email'] . ' na oferta #' . $offer['id'] . '.');
        } catch (Throwable $exception) {
            SystemLog::record(null, 'email_oferta_falhou', 'Falha ao enviar e-mail da oferta #' . $offer['id'] . ': ' . $exception->getMessage());
        }
    }

    private static function emailBody(array $offer, string $link): string
    {
        $date = date('d/m/Y', strtotime($offer['data_consulta']));
        $start = substr($offer['hora_inicio'], 0, 5);
        $end = substr($offer['hora_fim'], 0, 5);
        $expiration = date('d/m/Y H:i', strtotime($offer['expira_em']));
        $type = offer_type_label($offer['tipo'] ?? 'fila_espera');

        return "Olá, {$offer['paciente']}.\n\n"
            . "Surgiu uma vaga compatível para sua consulta.\n\n"
            . "Tipo: {$type}\n"
            . "Data: {$date}\n"
            . "Horário: {$start} - {$end}\n"
            . "Médico: {$offer['medico']}\n"
            . "Especialidade: {$offer['especialidade']}\n"
            . "Unidade: {$offer['unidade']}\n\n"
            . "Você tem até {$expiration} para aceitar ou recusar a oferta pelo link abaixo:\n"
            . "{$link}\n\n"
            . "Se o prazo expirar, a vaga poderá ser oferecida ao próximo paciente.\n\n"
            . "FilaClin";
    }

    private static function lockOfferByToken(\PDO $pdo, string $token): ?array
    {
        $statement = $pdo->prepare("
            SELECT o.*, COALESCE(o.paciente_id, f.paciente_id) AS paciente_id
            FROM ofertas_vaga o
            LEFT JOIN fila_espera f ON f.id = o.fila_espera_id
            WHERE o.token = :token
            LIMIT 1
            FOR UPDATE
        ");
        $statement->execute(['token' => $token]);
        $offer = $statement->fetch();

        return $offer ?: null;
    }

    private static function acceptWaitlistOffer(\PDO $pdo, array $offer): void
    {
        $cancellationToken = bin2hex(random_bytes(32));

        $pdo->prepare("
            INSERT INTO agendamentos (agenda_id, paciente_id, usuario_id, origem, status, observacoes, token_cancelamento)
            VALUES (:agenda_id, :paciente_id, NULL, 'fila', 'agendado', :observacoes, :token_cancelamento)
        ")->execute([
            'agenda_id' => $offer['agenda_id'],
            'paciente_id' => $offer['paciente_id'],
            'observacoes' => 'Agendamento confirmado por oferta da fila de espera.',
            'token_cancelamento' => $cancellationToken,
        ]);

        $pdo->prepare("UPDATE agendas SET status = 'agendado' WHERE id = :id")->execute(['id' => $offer['agenda_id']]);

        if ($offer['fila_espera_id']) {
            $pdo->prepare("UPDATE fila_espera SET status = 'agendado' WHERE id = :id")->execute(['id' => $offer['fila_espera_id']]);
        }
    }

    private static function acceptAnticipation(\PDO $pdo, array $offer): void
    {
        if (!$offer['agendamento_origem_id']) {
            throw new RuntimeException('Oferta de antecipação sem consulta de origem.');
        }

        $statement = $pdo->prepare("
            SELECT a.id, a.agenda_id, a.status
            FROM agendamentos a
            WHERE a.id = :id
            LIMIT 1
            FOR UPDATE
        ");
        $statement->execute(['id' => $offer['agendamento_origem_id']]);
        $appointment = $statement->fetch();

        if (!$appointment || $appointment['status'] !== 'agendado') {
            throw new RuntimeException('Consulta original indisponível para antecipação.');
        }

        $oldScheduleId = (int) $appointment['agenda_id'];

        $pdo->prepare("
            UPDATE agendamentos
            SET agenda_id = :nova_agenda_id,
                observacoes = CONCAT(COALESCE(observacoes, ''), '\nConsulta antecipada por oferta inteligente.')
            WHERE id = :id
        ")->execute([
            'nova_agenda_id' => $offer['agenda_id'],
            'id' => $appointment['id'],
        ]);

        $pdo->prepare("UPDATE agendas SET status = 'agendado' WHERE id = :id")->execute(['id' => $offer['agenda_id']]);
        $pdo->prepare("UPDATE agendas SET status = 'disponivel' WHERE id = :id")->execute(['id' => $oldScheduleId]);
    }

    private static function detailSql(string $where): string
    {
        return "
            SELECT o.*, p.nome AS paciente, p.cpf, p.telefone, p.email, a.token_cancelamento,
                GREATEST(TIMESTAMPDIFF(SECOND, NOW(), o.expira_em), 0) AS segundos_restantes,
                e.nome AS especialidade, ag.data_consulta, ag.hora_inicio, ag.hora_fim,
                m.nome AS medico, u.nome AS unidade, u.sala, u.endereco, u.bairro, u.cidade,
                u.telefone AS unidade_telefone,
                ag_old.data_consulta AS data_original, ag_old.hora_inicio AS hora_original
            FROM ofertas_vaga o
            LEFT JOIN fila_espera f ON f.id = o.fila_espera_id
            INNER JOIN pacientes p ON p.id = COALESCE(o.paciente_id, f.paciente_id)
            INNER JOIN agendas ag ON ag.id = o.agenda_id
            INNER JOIN especialidades e ON e.id = ag.especialidade_id
            INNER JOIN medicos m ON m.id = ag.medico_id
            INNER JOIN unidades u ON u.id = ag.unidade_id
            LEFT JOIN agendamentos a ON a.agenda_id = ag.id
                AND a.paciente_id = p.id
                AND a.status = 'agendado'
            LEFT JOIN agendamentos a_old ON a_old.id = o.agendamento_origem_id
            LEFT JOIN agendas ag_old ON ag_old.id = a_old.agenda_id
            WHERE {$where}
            LIMIT 1
        ";
    }
}
