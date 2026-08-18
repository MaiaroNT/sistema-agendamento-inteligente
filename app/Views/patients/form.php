<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="mb-4">
                <h1 class="h3 mb-1"><?= e($title) ?></h1>
                <p class="text-muted mb-0">Mantenha os dados de contato atualizados para ofertas de vaga.</p>
            </div>

            <form class="card" method="post" action="<?= e(url($action)) ?>">
                <div class="card-body">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="nome">Nome</label>
                            <input class="form-control" id="nome" name="nome" value="<?= e(old('nome', $patient['nome'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="cpf">CPF</label>
                            <input class="form-control" id="cpf" name="cpf" value="<?= e(old('cpf', $patient['cpf'] ?? '')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="telefone">Telefone</label>
                            <input class="form-control" id="telefone" name="telefone" value="<?= e(old('telefone', $patient['telefone'] ?? '')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="email">E-mail</label>
                            <input class="form-control" id="email" type="email" name="email" value="<?= e(old('email', $patient['email'] ?? '')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="data_nascimento">Data de nascimento</label>
                            <input class="form-control" id="data_nascimento" type="date" name="data_nascimento" value="<?= e(old('data_nascimento', $patient['data_nascimento'] ?? '')) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="observacoes">Observacoes</label>
                            <textarea class="form-control" id="observacoes" name="observacoes" rows="3"><?= e(old('observacoes', $patient['observacoes'] ?? '')) ?></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" id="preferencial" type="checkbox" name="preferencial" value="1" <?= old('preferencial', $patient['preferencial'] ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="preferencial">Paciente preferencial</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a class="btn btn-outline-secondary" href="<?= e(url('pacientes')) ?>">Cancelar</a>
                    <button class="btn btn-primary" type="submit">Salvar</button>
                </div>
            </form>
        </main>
    </div>
</div>
