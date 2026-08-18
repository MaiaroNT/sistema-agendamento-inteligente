<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="mb-4">
                <h1 class="h3 mb-1"><?= e($title) ?></h1>
                <p class="text-muted mb-0">Organize os locais onde os atendimentos acontecem.</p>
            </div>

            <form class="card" method="post" action="<?= e(url($action)) ?>">
                <div class="card-body">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label" for="nome">Nome</label>
                            <input class="form-control" id="nome" name="nome" value="<?= e(old('nome', $unit['nome'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="sala">Sala</label>
                            <input class="form-control" id="sala" name="sala" value="<?= e(old('sala', $unit['sala'] ?? '')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="status">Status</label>
                            <?php $status = old('status', $unit['status'] ?? 'ativo'); ?>
                            <select class="form-select" id="status" name="status">
                                <option value="ativo" <?= $status === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                                <option value="inativo" <?= $status === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="endereco">Endereco</label>
                            <input class="form-control" id="endereco" name="endereco" value="<?= e(old('endereco', $unit['endereco'] ?? '')) ?>">
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a class="btn btn-outline-secondary" href="<?= e(url('unidades')) ?>">Cancelar</a>
                    <button class="btn btn-primary" type="submit">Salvar</button>
                </div>
            </form>
        </main>
    </div>
</div>
