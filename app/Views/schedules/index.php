<?php
$statusLabels = [
    'disponivel' => 'Disponíveis',
    'agendado' => 'Agendados',
    'cancelado' => 'Cancelados',
    'concluido' => 'Concluídos',
];
$weekdays = [
    1 => 'Segunda-feira',
    2 => 'Terça-feira',
    3 => 'Quarta-feira',
    4 => 'Quinta-feira',
    5 => 'Sexta-feira',
    6 => 'Sábado',
    7 => 'Domingo',
];
?>

<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="agenda-header mb-3">
                <div>
                    <span class="text-muted small text-uppercase fw-semibold">Painel administrativo</span>
                    <h1 class="h3 mb-1">Agenda</h1>
                    <p class="text-muted mb-0">
                        <?= $viewMode === 'toda' ? 'Exibindo toda a agenda cadastrada.' : 'Exibindo os próximos 5 dias da agenda.' ?>
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-primary" href="<?= e(url('agenda/novo')) ?>">Horário único</a>
                    <a class="btn btn-primary" href="<?= e(url('agenda/gerar')) ?>">Gerar horários</a>
                </div>
            </div>

            <div class="agenda-view-switch mb-4">
                <a class="btn <?= $viewMode === '5dias' ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('agenda')) ?>">Próximos 5 dias</a>
                <a class="btn <?= $viewMode === 'toda' ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('agenda?visualizacao=toda')) ?>">Toda agenda</a>
            </div>

            <div class="agenda-summary mb-4">
                <div class="agenda-summary-item agenda-summary-total">
                    <span>Total filtrado</span>
                    <strong><?= e($summary['total']) ?></strong>
                </div>
                <?php foreach ($statusLabels as $status => $label): ?>
                    <?php
                    $statusQuery = array_filter([
                        'visualizacao' => $viewMode === 'toda' ? 'toda' : null,
                        'status' => $status,
                    ]);
                    ?>
                    <a class="agenda-summary-item <?= ($filters['status'] ?? '') === $status ? 'active' : '' ?>" href="<?= e(url('agenda?' . http_build_query($statusQuery))) ?>">
                        <span><?= e($label) ?></span>
                        <strong><?= e($summary[$status]) ?></strong>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <strong>Ultimas chamadas da fila inteligente</strong>
                        <div class="text-muted small">Enquanto uma chamada estiver pendente, o sistema aguarda 15 minutos antes de chamar outra pessoa. Se o paciente recusar, chama o próximo imediatamente.</div>
                    </div>
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(url('fila-espera')) ?>">Ver fila</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th>Tipo</th>
                                <th>Vaga ofertada</th>
                                <th>Chamado em</th>
                                <th>Prazo</th>
                                <th>Status</th>
                                <th class="text-end">Link</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOffers)): ?>
                                <tr><td class="text-muted" colspan="7">Nenhuma chamada gerada até o momento.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($recentOffers as $offer): ?>
                                <?php $minutesLeft = (int) ceil(((int) ($offer['segundos_restantes'] ?? 0)) / 60); ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e($offer['paciente']) ?></div>
                                        <small class="text-muted"><?= e($offer['telefone'] ?: $offer['email'] ?: 'Contato não informado') ?></small>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-light text-dark border">
                                            <?= ($offer['tipo'] ?? 'fila_espera') === 'antecipacao' ? 'Antecipacao' : 'Fila' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= e(date('d/m/Y', strtotime($offer['data_consulta']))) ?>
                                        <?= e(substr($offer['hora_inicio'], 0, 5)) ?><br>
                                        <small class="text-muted"><?= e($offer['medico']) ?> / <?= e($offer['especialidade']) ?></small>
                                    </td>
                                    <td>
                                        <?= e(date('d/m/Y H:i', strtotime($offer['criado_em']))) ?>
                                    </td>
                                    <td>
                                        <?= e(date('d/m/Y H:i', strtotime($offer['expira_em']))) ?>
                                        <?php if ($offer['status'] === 'pendente'): ?>
                                            <small class="d-block text-muted">
                                                <?= $minutesLeft > 0 ? e($minutesLeft . ' min restantes') : 'Expirando' ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge <?= e(status_badge_class($offer['status'])) ?>"><?= e($offer['status']) ?></span></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('oferta?token=' . $offer['token'])) ?>" target="_blank">Abrir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <form class="card filter-card agenda-filter mb-4" method="get" action="<?= e(url('agenda')) ?>">
                <div class="card-body">
                    <input type="hidden" name="visualizacao" value="<?= e($viewMode) ?>">
                    <div class="row g-3 align-items-end" data-linked-medico-especialidade>
                        <div class="col-md-2">
                            <label class="form-label" for="data_inicio">De</label>
                            <input class="form-control" id="data_inicio" type="date" name="data_inicio" value="<?= e($filters['data_inicio'] ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" for="data_fim">Até</label>
                            <input class="form-control" id="data_fim" type="date" name="data_fim" value="<?= e($filters['data_fim'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="medico_id">Médico</label>
                            <select class="form-select" id="medico_id" name="medico_id" data-doctor-select>
                                <option value="">Todos</option>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?= e($doctor['id']) ?>" data-specialties="<?= e($doctor['especialidade_ids'] ?? '') ?>" <?= (string) ($filters['medico_id'] ?? '') === (string) $doctor['id'] ? 'selected' : '' ?>>
                                        <?= e($doctor['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="especialidade_id">Especialidade</label>
                            <select class="form-select" id="especialidade_id" name="especialidade_id" data-specialty-select>
                                <option value="">Todas</option>
                                <?php foreach ($specialties as $specialty): ?>
                                    <option value="<?= e($specialty['id']) ?>" <?= (string) ($filters['especialidade_id'] ?? '') === (string) $specialty['id'] ? 'selected' : '' ?>>
                                        <?= e($specialty['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" for="status">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Todos</option>
                                <?php foreach (array_keys($statusLabels) as $status): ?>
                                    <option value="<?= e($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= e($statusLabels[$status]) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a class="btn btn-outline-secondary" href="<?= e(url('agenda' . ($viewMode === 'toda' ? '?visualizacao=toda' : ''))) ?>">Limpar</a>
                            <button class="btn btn-primary" type="submit">Aplicar filtros</button>
                        </div>
                    </div>
                </div>
            </form>

            <?php if (!$schedules): ?>
                <div class="card">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h2 class="h5 mb-1">Nenhum horário encontrado</h2>
                            <p class="text-muted mb-0">Ajuste os filtros ou gere novos horários para a agenda.</p>
                        </div>
                        <a class="btn btn-primary" href="<?= e(url('agenda/gerar')) ?>">Gerar horários</a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="agenda-day-list">
                <?php foreach ($groupedSchedules as $group): ?>
                    <section class="agenda-day">
                        <div class="agenda-day-header">
                            <div>
                                <span class="text-muted small"><?= e($weekdays[(int) date('N', strtotime($group['date']))]) ?></span>
                                <h2 class="h5 mb-0"><?= e(date('d/m/Y', strtotime($group['date']))) ?></h2>
                            </div>
                            <div class="agenda-day-meta">
                                <span><?= e(count($group['items'])) ?> horário(s)</span>
                                <span><?= e($group['summary']['disponivel']) ?> livre(s)</span>
                                <span><?= e($group['summary']['agendado']) ?> agendado(s)</span>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table agenda-table agenda-table-modern align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Horário</th>
                                        <th>Atendimento</th>
                                        <th>Paciente</th>
                                        <th>Local</th>
                                        <th>Status</th>
                                        <th class="text-end">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($group['items'] as $schedule): ?>
                                        <tr>
                                            <td>
                                                <strong><?= e(substr($schedule['hora_inicio'], 0, 5)) ?></strong>
                                                <span class="text-muted small d-block">até <?= e(substr($schedule['hora_fim'], 0, 5)) ?></span>
                                            </td>
                                            <td>
                                                <div class="fw-semibold"><?= e($schedule['medico']) ?></div>
                                                <span class="text-muted small"><?= e($schedule['especialidade']) ?></span>
                                            </td>
                                            <td>
                                                <?= $schedule['paciente'] ? e($schedule['paciente']) : '<span class="text-muted">Sem paciente</span>' ?>
                                            </td>
                                            <td><?= e($schedule['unidade']) ?></td>
                                            <td>
                                                <span class="badge <?= e(status_badge_class($schedule['status'])) ?>"><?= e($statusLabels[$schedule['status']] ?? ucfirst($schedule['status'])) ?></span>
                                            </td>
                                            <td class="text-end">
                                                <?php if (in_array($schedule['status'], ['disponivel', 'agendado'], true)): ?>
                                                    <div class="dropdown agenda-actions">
                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            Ações
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <?php if ($schedule['status'] === 'disponivel'): ?>
                                                                <a class="dropdown-item" href="<?= e(url('agendamentos/novo?agenda_id=' . $schedule['id'])) ?>">Agendar</a>
                                                                <a class="dropdown-item" href="<?= e(url('agenda/editar?id=' . $schedule['id'])) ?>">Editar</a>
                                                                <form method="post" action="<?= e(url('agenda/excluir')) ?>" onsubmit="return confirm('Excluir este horário?')">
                                                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                                    <input type="hidden" name="id" value="<?= e($schedule['id']) ?>">
                                                                    <button class="dropdown-item text-danger" type="submit">Excluir</button>
                                                                </form>
                                                            <?php else: ?>
                                                                <form method="post" action="<?= e(url('agendamentos/concluir')) ?>" onsubmit="return confirm('Marcar consulta como concluída?')">
                                                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                                    <input type="hidden" name="agenda_id" value="<?= e($schedule['id']) ?>">
                                                                    <button class="dropdown-item" type="submit">Concluir</button>
                                                                </form>
                                                                <form method="post" action="<?= e(url('agendamentos/faltou')) ?>" onsubmit="return confirm('Marcar paciente como falta?')">
                                                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                                    <input type="hidden" name="agenda_id" value="<?= e($schedule['id']) ?>">
                                                                    <button class="dropdown-item" type="submit">Faltou</button>
                                                                </form>
                                                                <form method="post" action="<?= e(url('agendamentos/cancelar')) ?>" onsubmit="return confirm('Cancelar consulta e liberar vaga?')">
                                                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                                    <input type="hidden" name="agenda_id" value="<?= e($schedule['id']) ?>">
                                                                    <button class="dropdown-item text-danger" type="submit">Cancelar</button>
                                                                </form>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted small">Sem ação</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</div>
