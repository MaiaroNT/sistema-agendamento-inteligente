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
