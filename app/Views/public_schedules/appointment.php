<main class="page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <?php if (!$appointment): ?>
                    <div class="card">
                        <div class="card-body">
                            <h1 class="h4">Consulta não encontrada</h1>
                            <p class="text-muted mb-3">
                                A consulta informada não existe ou não está mais disponível.
                            </p>
                            <a class="btn btn-primary" href="<?= e(url('horarios')) ?>">Ver horários disponíveis</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <strong>Minha consulta</strong>
                            <span class="badge <?= e(status_badge_class($appointment['agendamento_status'])) ?>">
                                <?= e(status_label($appointment['agendamento_status'])) ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <h1 class="h4 mb-3">Ola, <?= e($appointment['paciente']) ?></h1>
                            <p class="text-muted">
                                Confira os dados da sua consulta. Para uma nova consulta, use a busca por CPF em Minhas consultas.
                            </p>

                            <dl class="row mb-4">
                                <dt class="col-sm-4">Data</dt>
                                <dd class="col-sm-8"><?= e(date('d/m/Y', strtotime($appointment['data_consulta']))) ?></dd>
                                <dt class="col-sm-4">Horário</dt>
                                <dd class="col-sm-8"><?= e(substr($appointment['hora_inicio'], 0, 5)) ?> - <?= e(substr($appointment['hora_fim'], 0, 5)) ?></dd>
                                <dt class="col-sm-4">Médico</dt>
                                <dd class="col-sm-8"><?= e($appointment['medico']) ?></dd>
                                <dt class="col-sm-4">Especialidade</dt>
                                <dd class="col-sm-8"><?= e($appointment['especialidade']) ?></dd>
                                <dt class="col-sm-4">Unidade</dt>
                                <dd class="col-sm-8"><?= e($appointment['unidade']) ?></dd>
                                <dt class="col-sm-4">Endereço</dt>
                                <dd class="col-sm-8">
                                    <?= e($appointment['endereco'] ?? '-') ?>
                                    <?php if (!empty($appointment['bairro']) || !empty($appointment['cidade'])): ?>
                                        <span class="d-block text-muted"><?= e(trim(($appointment['bairro'] ?? '') . ((!empty($appointment['bairro']) && !empty($appointment['cidade'])) ? ' - ' : '') . ($appointment['cidade'] ?? ''))) ?></span>
                                    <?php endif; ?>
                                </dd>
                                <dt class="col-sm-4">Sala</dt>
                                <dd class="col-sm-8"><?= e($appointment['sala'] ?? '-') ?></dd>
                                <dt class="col-sm-4">Telefone da unidade</dt>
                                <dd class="col-sm-8"><?= e($appointment['unidade_telefone'] ?? '-') ?></dd>
                                <dt class="col-sm-4">Telefone</dt>
                                <dd class="col-sm-8"><?= e($appointment['telefone'] ?? '-') ?></dd>
                            </dl>

                            <div class="copy-box">
                                <span>Consulta por CPF</span>
                                <a href="<?= e(url('minhas-consultas?cpf=' . urlencode($appointment['cpf'] ?? ''))) ?>">Abrir Minhas consultas</a>
                            </div>
                        </div>
                        <div class="card-footer bg-white d-flex flex-wrap justify-content-between gap-2">
                            <a class="btn btn-outline-secondary" href="<?= e(url('horarios')) ?>">Ver outros horários</a>

                            <?php if ($appointment['agendamento_status'] === 'agendado'): ?>
                                <form method="post" action="<?= e(url('minha-consulta/cancelar')) ?>" onsubmit="return confirm('Deseja cancelar esta consulta?')">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="token" value="<?= e($appointment['token_cancelamento']) ?>">
                                    <button class="btn btn-outline-danger" type="submit">Cancelar consulta</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
