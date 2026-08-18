<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="mb-4">
                <h1 class="h3 mb-1"><?= e($title) ?></h1>
                <p class="text-muted mb-0">Defina quem pode acessar o painel e qual perfil sera aplicado.</p>
            </div>

            <form class="card" method="post" action="<?= e(url($action)) ?>">
                <div class="card-body">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="nome">Nome</label>
                            <input class="form-control" id="nome" name="nome" value="<?= e(old('nome', $adminUser['nome'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">E-mail</label>
                            <input class="form-control" id="email" type="email" name="email" value="<?= e(old('email', $adminUser['email'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="senha">Senha</label>
                            <input class="form-control" id="senha" type="password" name="senha" <?= $adminUser ? '' : 'required' ?>>
                            <?php if ($adminUser): ?>
                                <small class="text-muted">Deixe em branco para manter a senha atual.</small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="perfil">Perfil</label>
                            <?php $perfil = old('perfil', $adminUser['perfil'] ?? 'atendente'); ?>
                            <select class="form-select" id="perfil" name="perfil">
                                <option value="atendente" <?= $perfil === 'atendente' ? 'selected' : '' ?>>Atendente</option>
                                <option value="administrador" <?= $perfil === 'administrador' ? 'selected' : '' ?>>Administrador</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="status">Status</label>
                            <?php $status = old('status', $adminUser['status'] ?? 'ativo'); ?>
                            <select class="form-select" id="status" name="status">
                                <option value="ativo" <?= $status === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                                <option value="inativo" <?= $status === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a class="btn btn-outline-secondary" href="<?= e(url('usuarios')) ?>">Cancelar</a>
                    <button class="btn btn-primary" type="submit">Salvar</button>
                </div>
            </form>
        </main>
    </div>
</div>
