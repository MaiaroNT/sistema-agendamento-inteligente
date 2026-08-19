<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Logs do Sistema</h1>
                    <p class="text-muted mb-0">Acompanhe ações relevantes realizadas no painel e no site público.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-primary" href="<?= e(url('relatorios/consultas')) ?>">Consultas</a>
                    <a class="btn btn-outline-primary" href="<?= e(url('relatorios/fila-espera')) ?>">Fila</a>
                    <a class="btn btn-primary" href="<?= e(url('relatorios/logs?' . http_build_query(array_filter($filters)) . '&export=csv')) ?>">Exportar CSV</a>
                </div>
            </div>

            <form class="card mb-4" method="get" action="<?= e(url('relatorios/logs')) ?>">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label" for="data_inicio">De</label>
                            <input class="form-control" id="data_inicio" type="date" name="data_inicio" value="<?= e($filters['data_inicio'] ?? '') ?>">
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label" for="data_fim">Até</label>
                            <input class="form-control" id="data_fim" type="date" name="data_fim" value="<?= e($filters['data_fim'] ?? '') ?>">
                        </div>
                        <div class="col-lg-4 col-md-8">
                            <label class="form-label" for="acao">Ação</label>
                            <select class="form-select" id="acao" name="acao">
                                <option value="">Todas</option>
                                <?php foreach ($actions as $action): ?>
                                    <option value="<?= e($action) ?>" <?= ($filters['acao'] ?? '') === $action ? 'selected' : '' ?>>
                                        <?= e(system_action_label($action)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 d-flex gap-2">
                            <a class="btn btn-outline-secondary w-100" href="<?= e(url('relatorios/logs')) ?>">Limpar</a>
                            <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Usuário</th>
                                <th>Ação</th>
                                <th>Descrição</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$logs): ?>
                                <tr><td class="text-muted" colspan="4">Nenhum log encontrado para os filtros informados.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?= e(date('d/m/Y H:i', strtotime($log['criado_em']))) ?></td>
                                    <td>
                                        <div><?= e($log['usuario'] ?? 'Sistema/Público') ?></div>
                                        <small class="text-muted"><?= e($log['perfil'] ?? '-') ?></small>
                                    </td>
                                    <td><span class="badge text-bg-light text-dark border"><?= e(system_action_label($log['acao'])) ?></span></td>
                                    <td><?= e($log['descricao'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
