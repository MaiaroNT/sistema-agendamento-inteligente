<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Relatório de Fila e Ofertas</h1>
                    <p class="text-muted mb-0">
                        Monitore pacientes aguardando, ofertas da fila e antecipações de consulta.
                        <?= $viewMode === 'tudo' ? 'Exibindo todo o histórico.' : 'Exibindo o mês atual.' ?>
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-primary" href="<?= e(url('relatorios/consultas')) ?>">Relatório de consultas</a>
                    <a class="btn btn-outline-primary" href="<?= e(url('relatorios/logs')) ?>">Logs</a>
                    <a class="btn btn-primary" href="<?= e(url('relatorios/fila-espera?' . http_build_query(array_filter($filters)) . '&export=csv')) ?>">Exportar CSV</a>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <a class="btn btn-sm <?= $viewMode === 'mes' ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('relatorios/fila-espera')) ?>">Mês atual</a>
                <a class="btn btn-sm <?= $viewMode === 'tudo' ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('relatorios/fila-espera?visualizacao=tudo')) ?>">Ver todo o histórico</a>
            </div>

            <form class="card mb-4" method="get" action="<?= e(url('relatorios/fila-espera')) ?>">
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
                            <label class="form-label" for="status_fila">Status fila</label>
                            <select class="form-select" id="status_fila" name="status_fila">
                                <option value="">Todos</option>
                                <?php foreach (['aguardando', 'ofertado', 'agendado', 'vencido', 'cancelado'] as $status): ?>
                                    <option value="<?= e($status) ?>" <?= ($filters['status_fila'] ?? '') === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="status_oferta">Status oferta</label>
                            <select class="form-select" id="status_oferta" name="status_oferta">
                                <option value="">Todos</option>
                                <?php foreach (['pendente', 'aceita', 'recusada', 'expirada'] as $status): ?>
                                    <option value="<?= e($status) ?>" <?= ($filters['status_oferta'] ?? '') === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a class="btn btn-outline-secondary" href="<?= e(url('relatorios/fila-espera')) ?>">Limpar</a>
                            <button class="btn btn-primary" type="submit">Filtrar</button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Na fila</span><div class="display-6 fw-semibold"><?= e($summary['total']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Aguardando</span><div class="display-6 fw-semibold"><?= e($summary['aguardando']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Ofertas</span><div class="display-6 fw-semibold"><?= e($summary['total_ofertas']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Aceitas</span><div class="display-6 fw-semibold"><?= e($summary['aceitas']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Recusadas</span><div class="display-6 fw-semibold"><?= e($summary['recusadas']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Expiradas</span><div class="display-6 fw-semibold"><?= e($summary['expiradas']) ?></div></div></div>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <div class="card stat-card"><div class="card-body"><span class="text-muted small">Vencidas</span><div class="display-6 fw-semibold"><?= e($summary['vencido']) ?></div></div></div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Entradas na fila</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Especialidade</th>
                                        <th>Atendimento</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$items): ?>
                                        <tr><td class="text-muted" colspan="4">Nenhuma entrada encontrada.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td>
                                                <?= e($item['paciente']) ?><br>
                                                <small class="text-muted"><?= $item['preferencial'] ? 'Preferencial' : 'Comum' ?></small>
                                            </td>
                                            <td>
                                                <?= e($item['especialidade']) ?><br>
                                                <small class="text-muted"><?= e($item['medico'] ?? 'Qualquer médico') ?></small>
                                            </td>
                                            <td>
                                                A partir de <?= e(date('d/m/Y', strtotime($item['data_desejada']))) ?>
                                                <?php if (!empty($item['data_limite'])): ?>
                                                    <br><small class="text-muted">Até <?= e(date('d/m/Y', strtotime($item['data_limite']))) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge <?= e(status_badge_class($item['status'])) ?>"><?= e(status_label($item['status'])) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Ofertas de vaga</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Tipo</th>
                                        <th>Vaga</th>
                                        <th>Envio/Prazo</th>
                                        <th>Status</th>
                                        <th>Resposta</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$offers): ?>
                                        <tr><td class="text-muted" colspan="6">Nenhuma oferta encontrada.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($offers as $offer): ?>
                                        <?php $minutesLeft = (int) ceil(((int) ($offer['segundos_restantes'] ?? 0)) / 60); ?>
                                        <tr>
                                            <td><?= e($offer['paciente']) ?></td>
                                            <td>
                                                <span class="badge text-bg-light text-dark border">
                                                    <?= e(offer_type_label($offer['tipo'] ?? 'fila_espera')) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?= e(date('d/m/Y', strtotime($offer['data_consulta']))) ?> <?= e(substr($offer['hora_inicio'], 0, 5)) ?><br>
                                                <small class="text-muted"><?= e($offer['medico']) ?> / <?= e($offer['especialidade']) ?></small>
                                            </td>
                                            <td>
                                                <span class="d-block"><?= e(date('d/m/Y H:i', strtotime($offer['criado_em']))) ?></span>
                                                <small class="text-muted">
                                                    Até <?= e(date('d/m/Y H:i', strtotime($offer['expira_em']))) ?>
                                                    <?= $offer['status'] === 'pendente' && $minutesLeft > 0 ? e(' (' . $minutesLeft . ' min)') : '' ?>
                                                </small>
                                            </td>
                                            <td><span class="badge <?= e(status_badge_class($offer['status'])) ?>"><?= e(status_label($offer['status'])) ?></span></td>
                                            <td><?= $offer['respondida_em'] ? e(date('d/m/Y H:i', strtotime($offer['respondida_em']))) : '<span class="text-muted">Pendente</span>' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
