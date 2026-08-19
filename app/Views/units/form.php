<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="mb-4">
                <h1 class="h3 mb-1"><?= e($title) ?></h1>
                <p class="text-muted mb-0">Cadastre os dados da clínica, unidade ou consultório usado na agenda.</p>
            </div>

            <form class="card" method="post" action="<?= e(url($action)) ?>">
                <div class="card-body">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="nome">Nome da clínica/unidade</label>
                            <input class="form-control" id="nome" name="nome" value="<?= e(old('nome', $unit['nome'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="telefone">Telefone</label>
                            <input class="form-control" id="telefone" name="telefone" value="<?= e(old('telefone', $unit['telefone'] ?? '')) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="status">Status</label>
                            <?php $status = old('status', $unit['status'] ?? 'ativo'); ?>
                            <select class="form-select" id="status" name="status">
                                <option value="ativo" <?= $status === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                                <option value="inativo" <?= $status === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="endereco">Endereço</label>
                            <input class="form-control" id="endereco" name="endereco" value="<?= e(old('endereco', $unit['endereco'] ?? '')) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="bairro">Bairro</label>
                            <input class="form-control" id="bairro" name="bairro" value="<?= e(old('bairro', $unit['bairro'] ?? '')) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="cidade">Cidade</label>
                            <input class="form-control" id="cidade" name="cidade" value="<?= e(old('cidade', $unit['cidade'] ?? '')) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="sala">Sala</label>
                            <input class="form-control" id="sala" name="sala" value="<?= e(old('sala', $unit['sala'] ?? '')) ?>">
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
