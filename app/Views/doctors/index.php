<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Medicos</h1>
                    <p class="text-muted mb-0">Cadastro com relacionamento M/N entre medicos e especialidades.</p>
                </div>
                <a class="btn btn-primary" href="<?= e(url('medicos/novo')) ?>">Novo médico</a>
            </div>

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
