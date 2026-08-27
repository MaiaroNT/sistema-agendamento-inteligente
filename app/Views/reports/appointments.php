<?php
$formatPercent = fn ($value): string => number_format((float) $value, 1, ',', '.') . '%';
?>

<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Relatório de Consultas</h1>
                    <p class="text-muted mb-0">
                        Acompanhe consultas por período, médico, especialidade e status.
                        <?= $viewMode === 'tudo' ? 'Exibindo todo o histórico.' : 'Exibindo o mês atual.' ?>
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-primary" href="<?= e(url('relatorios/fila-espera')) ?>">Relatório da fila</a>
                    <a class="btn btn-outline-primary" href="<?= e(url('relatorios/logs')) ?>">Logs</a>
                    <a class="btn btn-primary" href="<?= e(url('relatorios/consultas?' . http_build_query(array_filter($filters)) . '&export=csv')) ?>">Exportar CSV</a>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <a class="btn btn-sm <?= $viewMode === 'mes' ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('relatorios/consultas')) ?>">Mês atual</a>
                <a class="btn btn-sm <?= $viewMode === 'tudo' ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('relatorios/consultas?visualizacao=tudo')) ?>">Ver todo o histórico</a>
            </div>

            <form class="card mb-4" method="get" action="<?= e(url('relatorios/consultas')) ?>">
                <div class="card-body">
                    <input type="hidden" name="visualizacao" value="<?= e($viewMode) ?>">
                    <div class="row g-3 align-items-end">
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
                            <select class="form-select" id="medico_id" name="medico_id">
                                <option value="">Todos</option>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?= e($doctor['id']) ?>" <?= (string) ($filters['medico_id'] ?? '') === (string) $doctor['id'] ? 'selected' : '' ?>>
                                        <?= e($doctor['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="especialidade_id">Especialidade</label>
                            <select class="form-select" id="especialidade_id" name="especialidade_id">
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
                                <?php foreach (['agendado', 'cancelado', 'concluido', 'faltou'] as $status): ?>
                                    <option value="<?= e($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a class="btn btn-outline-secondary" href="<?= e(url('relatorios/consultas')) ?>">Limpar</a>
                            <button class="btn btn-primary" type="submit">Filtrar</button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Total</span><div class="display-6 fw-semibold"><?= e($summary['total']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Agendadas</span><div class="display-6 fw-semibold"><?= e($summary['agendadas']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Canceladas</span><div class="display-6 fw-semibold"><?= e($summary['canceladas']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Concluídas</span><div class="display-6 fw-semibold"><?= e($summary['concluidas']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Faltas</span><div class="display-6 fw-semibold"><?= e($summary['faltas']) ?></div></div></div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-4">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <strong>Resumo por status</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th class="text-end">Consultas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$statusBreakdown): ?>
                                        <tr><td class="text-muted" colspan="2">Nenhum dado encontrado.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($statusBreakdown as $item): ?>
                                        <tr>
                                            <td><span class="badge <?= e(status_badge_class($item['status'])) ?>"><?= e(status_label($item['status'])) ?></span></td>
                                            <td class="text-end fw-semibold"><?= e((int) $item['total']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <strong>Resumo por origem</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Origem</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Cancel.</th>
                                        <th class="text-end">Faltas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$originBreakdown): ?>
                                        <tr><td class="text-muted" colspan="4">Nenhum dado encontrado.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($originBreakdown as $item): ?>
                                        <tr>
                                            <td><span class="badge badge-soft"><?= e(origin_label($item['origem'])) ?></span></td>
                                            <td class="text-end fw-semibold"><?= e((int) $item['total']) ?></td>
                                            <td class="text-end"><?= e((int) $item['canceladas']) ?></td>
                                            <td class="text-end"><?= e((int) $item['faltas']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <strong>Indicadores</strong>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                <span class="text-muted">Taxa de conclusão</span>
                                <strong><?= e($formatPercent($summary['taxa_conclusao'])) ?></strong>
                            </div>
                            <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                <span class="text-muted">Taxa de cancelamento</span>
                                <strong><?= e($formatPercent($summary['taxa_cancelamento'])) ?></strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Taxa de falta</span>
                                <strong><?= e($formatPercent($summary['taxa_falta'])) ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <strong>Desempenho por médico</strong>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Médico</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Agendadas</th>
                                <th class="text-end">Concluídas</th>
                                <th class="text-end">Canceladas</th>
                                <th class="text-end">Faltas</th>
                                <th class="text-end">Cancel.</th>
                                <th class="text-end">Falta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$doctorPerformance): ?>
                                <tr><td class="text-muted" colspan="8">Nenhum dado encontrado.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($doctorPerformance as $item): ?>
                                <tr>
                                    <td><?= e($item['medico']) ?></td>
                                    <td class="text-end fw-semibold"><?= e((int) $item['total']) ?></td>
                                    <td class="text-end"><?= e((int) $item['agendadas']) ?></td>
                                    <td class="text-end"><?= e((int) $item['concluidas']) ?></td>
                                    <td class="text-end"><?= e((int) $item['canceladas']) ?></td>
                                    <td class="text-end"><?= e((int) $item['faltas']) ?></td>
                                    <td class="text-end"><?= e($formatPercent($item['taxa_cancelamento'])) ?></td>
                                    <td class="text-end"><?= e($formatPercent($item['taxa_falta'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-4">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <strong>Consultas canceladas</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Data</th>
                                        <th>Médico</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$cancelledAppointments): ?>
                                        <tr><td class="text-muted" colspan="3">Nenhuma consulta cancelada.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($cancelledAppointments as $appointment): ?>
                                        <tr>
                                            <td><?= e($appointment['paciente']) ?></td>
                                            <td><?= e(date('d/m/Y', strtotime($appointment['data_consulta']))) ?> <?= e(substr($appointment['hora_inicio'], 0, 5)) ?></td>
                                            <td><?= e($appointment['medico']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <strong>Consultas concluídas</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Data</th>
                                        <th>Médico</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$completedAppointments): ?>
                                        <tr><td class="text-muted" colspan="3">Nenhuma consulta concluída.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($completedAppointments as $appointment): ?>
                                        <tr>
                                            <td><?= e($appointment['paciente']) ?></td>
                                            <td><?= e(date('d/m/Y', strtotime($appointment['data_consulta']))) ?> <?= e(substr($appointment['hora_inicio'], 0, 5)) ?></td>
                                            <td><?= e($appointment['medico']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <strong>Faltas do paciente</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Data</th>
                                        <th>Médico</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$noShowAppointments): ?>
                                        <tr><td class="text-muted" colspan="3">Nenhuma falta registrada.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($noShowAppointments as $appointment): ?>
                                        <tr>
                                            <td><?= e($appointment['paciente']) ?></td>
                                            <td><?= e(date('d/m/Y', strtotime($appointment['data_consulta']))) ?> <?= e(substr($appointment['hora_inicio'], 0, 5)) ?></td>
                                            <td><?= e($appointment['medico']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <strong>Consultas encontradas</strong>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Paciente</th>
                                <th>Médico</th>
                                <th>Especialidade</th>
                                <th>Origem</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$appointments): ?>
                                <tr><td class="text-muted" colspan="6">Nenhuma consulta encontrada para os filtros informados.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($appointments as $appointment): ?>
                                <tr>
                                    <td><?= e(date('d/m/Y', strtotime($appointment['data_consulta']))) ?> <?= e(substr($appointment['hora_inicio'], 0, 5)) ?></td>
                                    <td><?= e($appointment['paciente']) ?></td>
                                    <td><?= e($appointment['medico']) ?></td>
                                    <td><?= e($appointment['especialidade']) ?></td>
                                    <td><span class="badge badge-soft"><?= e(origin_label($appointment['origem'])) ?></span></td>
                                    <td><span class="badge <?= e(status_badge_class($appointment['status'])) ?>"><?= e(status_label($appointment['status'])) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
