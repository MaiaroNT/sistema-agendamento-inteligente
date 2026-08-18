<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Usuários</h1>
                    <p class="text-muted mb-0">Acesso administrativo ao painel. Area exclusiva do administrador.</p>
                </div>
                <a class="btn btn-primary" href="<?= e(url('usuarios/novo')) ?>">Novo usuário</a>
            </div>

            <form class="card filter-card mb-4" method="get" action="<?= e(url('usuarios')) ?>">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-4">
                            <label class="form-label" for="q">Buscar</label>
                            <input class="form-control" id="q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Nome ou e-mail">
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label" for="perfil">Perfil</label>
                            <select class="form-select" id="perfil" name="perfil">
                                <option value="">Todos</option>
                                <option value="administrador" <?= ($filters['perfil'] ?? '') === 'administrador' ? 'selected' : '' ?>>Administrador</option>
                                <option value="atendente" <?= ($filters['perfil'] ?? '') === 'atendente' ? 'selected' : '' ?>>Atendente</option>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label" for="status">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Todos</option>
                                <option value="ativo" <?= ($filters['status'] ?? '') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                                <option value="inativo" <?= ($filters['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                            </select>
                        </div>
                        <div class="col-lg-4 d-flex gap-2">
                            <a class="btn btn-outline-secondary w-100" href="<?= e(url('usuarios')) ?>">Limpar</a>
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
                                <th>E-mail</th>
                                <th>Perfil</th>
                                <th>Status</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$users): ?>
                                <tr><td class="text-muted" colspan="5">Nenhum usuário encontrado para os filtros informados.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($users as $adminUser): ?>
                                <tr>
                                    <td><?= e($adminUser['nome']) ?></td>
                                    <td><?= e($adminUser['email']) ?></td>
                                    <td><span class="badge badge-soft"><?= e($adminUser['perfil']) ?></span></td>
                                    <td><span class="badge <?= e(status_badge_class($adminUser['status'])) ?>"><?= e(status_label($adminUser['status'])) ?></span></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('usuarios/editar?id=' . $adminUser['id'])) ?>">Editar</a>
                                        <form class="d-inline" method="post" action="<?= e(url('usuarios/excluir')) ?>" onsubmit="return confirm('Excluir este usuário?')">
                                            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= e($adminUser['id']) ?>">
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
