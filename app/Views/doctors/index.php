<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Médicos</h1>
                    <p class="text-muted mb-0">Cadastro com relacionamento M/N entre médicos e especialidades.</p>
                </div>
                <a class="btn btn-primary" href="<?= e(url('medicos/novo')) ?>">Novo médico</a>
            </div>

            <form class="card filter-card mb-4" method="get" action="<?= e(url('medicos')) ?>">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-4">
                            <label class="form-label" for="q">Buscar</label>
                            <input class="form-control" id="q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Nome, CRM, e-mail ou telefone">
                        </div>
                        <div class="col-lg-3">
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
                        <div class="col-lg-2">
                            <label class="form-label" for="status">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Todos</option>
                                <option value="ativo" <?= ($filters['status'] ?? '') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                                <option value="inativo" <?= ($filters['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                            </select>
                        </div>
                        <div class="col-lg-3 d-flex gap-2">
                            <a class="btn btn-outline-secondary w-100" href="<?= e(url('medicos')) ?>">Limpar</a>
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
                                <th>CRM</th>
                                <th>Especialidades</th>
                                <th>Status</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$doctors): ?>
                                <tr><td class="text-muted" colspan="5">Nenhum médico cadastrado.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($doctors as $doctor): ?>
                                <tr>
                                    <td>
                                        <div><?= e($doctor['nome']) ?></div>
                                        <small class="text-muted"><?= e($doctor['email'] ?? '') ?></small>
                                    </td>
                                    <td><?= e($doctor['crm']) ?></td>
                                    <td><?= e($doctor['especialidades'] ?? '-') ?></td>
                                    <td><span class="badge <?= e(status_badge_class($doctor['status'])) ?>"><?= e(status_label($doctor['status'])) ?></span></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('medicos/editar?id=' . $doctor['id'])) ?>">Editar</a>
                                        <form class="d-inline" method="post" action="<?= e(url('medicos/excluir')) ?>" onsubmit="return confirm('Excluir este médico?')">
                                            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= e($doctor['id']) ?>">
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
