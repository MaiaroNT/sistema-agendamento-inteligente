<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="mb-4">
                <h1 class="h3 mb-1"><?= e($title) ?></h1>
                <p class="text-muted mb-0">Vincule uma ou mais especialidades ao médico.</p>
            </div>

            <form class="card" method="post" action="<?= e(url($action)) ?>">
                <div class="card-body">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="nome">Nome</label>
                            <input class="form-control" id="nome" name="nome" value="<?= e(old('nome', $doctor['nome'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="crm">CRM</label>
                            <input class="form-control" id="crm" name="crm" value="<?= e(old('crm', $doctor['crm'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="status">Status</label>
                            <?php $status = old('status', $doctor['status'] ?? 'ativo'); ?>
                            <select class="form-select" id="status" name="status">
                                <option value="ativo" <?= $status === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                                <option value="inativo" <?= $status === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">E-mail</label>
                            <input class="form-control" id="email" type="email" name="email" value="<?= e(old('email', $doctor['email'] ?? '')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="telefone">Telefone</label>
                            <input class="form-control" id="telefone" name="telefone" value="<?= e(old('telefone', $doctor['telefone'] ?? '')) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Especialidades</label>
                            <div class="row g-2">
                                <?php if (!$specialties): ?>
                                    <div class="col-12 text-muted">Cadastre uma especialidade ativa antes de criar medicos.</div>
                                <?php endif; ?>
                                <?php foreach ($specialties as $specialty): ?>
                                    <?php
                                        $oldSpecialties = old('especialidades', $selectedSpecialties);
                                        $checked = in_array((int) $specialty['id'], array_map('intval', (array) $oldSpecialties), true);
                                    ?>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="form-check border rounded p-3 ps-5 bg-light">
                                            <input class="form-check-input" id="especialidade_<?= e($specialty['id']) ?>" type="checkbox" name="especialidades[]" value="<?= e($specialty['id']) ?>" <?= $checked ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="especialidade_<?= e($specialty['id']) ?>"><?= e($specialty['nome']) ?></label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a class="btn btn-outline-secondary" href="<?= e(url('medicos')) ?>">Cancelar</a>
                    <button class="btn btn-primary" type="submit">Salvar</button>
                </div>
            </form>
        </main>
    </div>
</div>
