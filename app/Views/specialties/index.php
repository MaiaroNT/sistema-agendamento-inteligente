<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Especialidades</h1>
                    <p class="text-muted mb-0">Áreas de atendimento vinculadas aos médicos e agendas.</p>
                </div>
                <a class="btn btn-primary" href="<?= e(url('especialidades/novo')) ?>">Nova especialidade</a>
            </div>

            <form class="card filter-card mb-4" method="get" action="<?= e(url('especialidades')) ?>">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-7">
                            <label class="form-label" for="q">Buscar</label>
                            <input class="form-control" id="q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Nome ou descrição">
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label" for="status">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Todos</option>
                                <option value="ativo" <?= ($filters['status'] ?? '') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                                <option value="inativo" <?= ($filters['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                            </select>
                        </div>
                        <div class="col-lg-3 d-flex gap-2">
                            <a class="btn btn-outline-secondary w-100" href="<?= e(url('especialidades')) ?>">Limpar</a>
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
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Status</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$specialties): ?>
                                <tr><td class="text-muted" colspan="4">Nenhuma especialidade cadastrada.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($specialties as $specialty): ?>
                                <tr>
                                    <td><?= e($specialty['nome']) ?></td>
                                    <td><?= e($specialty['descricao'] ?? '-') ?></td>
                                    <td><span class="badge <?= e(status_badge_class($specialty['status'])) ?>"><?= e(status_label($specialty['status'])) ?></span></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('especialidades/editar?id=' . $specialty['id'])) ?>">Editar</a>
                                        <form class="d-inline" method="post" action="<?= e(url('especialidades/excluir')) ?>" onsubmit="return confirm('Excluir esta especialidade?')">
                                            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= e($specialty['id']) ?>">
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                        </form>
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
