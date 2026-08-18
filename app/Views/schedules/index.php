<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Agenda</h1>
                    <p class="text-muted mb-0">Gerencie horarios, consultas e vagas que podem alimentar a fila inteligente.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-primary" href="<?= e(url('agenda/novo')) ?>">Horario unico</a>
                    <a class="btn btn-primary" href="<?= e(url('agenda/gerar')) ?>">Gerar horarios</a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl">
                    <div class="card stat-card compact-stat">
                        <div class="card-body">
                            <span class="text-muted small">Total filtrado</span>
                            <div class="h2 fw-semibold mb-0"><?= e($summary['total']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl">
                    <div class="card stat-card compact-stat">
                        <div class="card-body">
                            <span class="text-muted small">Disponiveis</span>
                            <div class="h2 fw-semibold mb-0"><?= e($summary['disponivel']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl">
                    <div class="card stat-card compact-stat">
                        <div class="card-body">
                            <span class="text-muted small">Agendados</span>
                            <div class="h2 fw-semibold mb-0"><?= e($summary['agendado']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl">
                    <div class="card stat-card compact-stat">
                        <div class="card-body">
                            <span class="text-muted small">Cancelados</span>
                            <div class="h2 fw-semibold mb-0"><?= e($summary['cancelado']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl">
                    <div class="card stat-card compact-stat">
                        <div class="card-body">
                            <span class="text-muted small">Concluidos</span>
                            <div class="h2 fw-semibold mb-0"><?= e($summary['concluido']) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <form class="card filter-card mb-4" method="get" action="<?= e(url('agenda')) ?>">
                <div class="card-body">
                    <div class="row g-3 align-items-end" data-linked-medico-especialidade>
                        <div class="col-md-2">
                            <label class="form-label" for="data_inicio">De</label>
                            <input class="form-control" id="data_inicio" type="date" name="data_inicio" value="<?= e($filters['data_inicio'] ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" for="data_fim">Ate</label>
                            <input class="form-control" id="data_fim" type="date" name="data_fim" value="<?= e($filters['data_fim'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="medico_id">Medico</label>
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
                                <?php foreach (['disponivel', 'agendado', 'cancelado', 'concluido'] as $status): ?>
                                    <option value="<?= e($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a class="btn btn-outline-secondary" href="<?= e(url('agenda')) ?>">Limpar</a>
                            <button class="btn btn-primary" type="submit">Filtrar</button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <strong>Horarios da agenda</strong>
                    <span class="text-muted small"><?= e($summary['total']) ?> registro(s)</span>
                </div>
                <div class="table-responsive">
                    <table class="table agenda-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Quando</th>
                                <th>Atendimento</th>
                                <th>Local/Paciente</th>
                                <th>Status</th>
                                <th class="text-end">Acoes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$schedules): ?>
                                <tr><td class="text-muted" colspan="5">Nenhum horario encontrado.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($schedules as $schedule): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e(date('d/m/Y', strtotime($schedule['data_consulta']))) ?></div>
                                        <div class="text-muted small"><?= e(substr($schedule['hora_inicio'], 0, 5)) ?> - <?= e(substr($schedule['hora_fim'], 0, 5)) ?></div>
                                    </td>
                                    <td>
                                        <div><?= e($schedule['medico']) ?></div>
                                        <span class="text-muted small"><?= e($schedule['especialidade']) ?></span>
                                    </td>
                                    <td>
                                        <div><?= e($schedule['unidade']) ?></div>
                                        <span class="text-muted small"><?= e($schedule['paciente'] ? 'Paciente: ' . $schedule['paciente'] : 'Sem paciente') ?></span>
                                    </td>
                                    <td><span class="badge <?= e(status_badge_class($schedule['status'])) ?>"><?= e($schedule['status']) ?></span></td>
                                    <td class="text-end">
                                        <?php if ($schedule['status'] === 'disponivel'): ?>
                                            <a class="btn btn-sm btn-success" href="<?= e(url('agendamentos/novo?agenda_id=' . $schedule['id'])) ?>">Agendar</a>
                                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('agenda/editar?id=' . $schedule['id'])) ?>">Editar</a>
                                            <form class="d-inline" method="post" action="<?= e(url('agenda/excluir')) ?>" onsubmit="return confirm('Excluir este horario?')">
                                                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="id" value="<?= e($schedule['id']) ?>">
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                            </form>
                                        <?php elseif ($schedule['status'] === 'agendado'): ?>
                                            <form class="d-inline" method="post" action="<?= e(url('agendamentos/concluir')) ?>" onsubmit="return confirm('Marcar consulta como concluida?')">
                                                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="agenda_id" value="<?= e($schedule['id']) ?>">
                                                <button class="btn btn-sm btn-success" type="submit">Concluir</button>
                                            </form>
                                            <form class="d-inline" method="post" action="<?= e(url('agendamentos/faltou')) ?>" onsubmit="return confirm('Marcar paciente como falta?')">
                                                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="agenda_id" value="<?= e($schedule['id']) ?>">
                                                <button class="btn btn-sm btn-outline-dark" type="submit">Faltou</button>
                                            </form>
                                            <form class="d-inline" method="post" action="<?= e(url('agendamentos/cancelar')) ?>" onsubmit="return confirm('Cancelar consulta e liberar vaga?')">
                                                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="agenda_id" value="<?= e($schedule['id']) ?>">
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Cancelar</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted small">Sem acao</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
