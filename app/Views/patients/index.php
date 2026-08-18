<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Pacientes</h1>
                    <p class="text-muted mb-0">Cadastro usado em agendamentos e fila de espera.</p>
                </div>
                <a class="btn btn-primary" href="<?= e(url('pacientes/novo')) ?>">Novo paciente</a>
            </div>

            <form class="card filter-card mb-4" method="get" action="<?= e(url('pacientes')) ?>">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-8">
                            <label class="form-label" for="q">Buscar</label>
                            <input class="form-control" id="q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Nome, CPF, e-mail ou telefone">
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label" for="preferencial">Preferencial</label>
                            <select class="form-select" id="preferencial" name="preferencial">
                                <option value="">Todos</option>
                                <option value="1" <?= ($filters['preferencial'] ?? '') === '1' ? 'selected' : '' ?>>Sim</option>
                                <option value="0" <?= ($filters['preferencial'] ?? '') === '0' ? 'selected' : '' ?>>Não</option>
                            </select>
                        </div>
                        <div class="col-lg-2 d-flex gap-2">
                            <a class="btn btn-outline-secondary w-100" href="<?= e(url('pacientes')) ?>">Limpar</a>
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
                                <th>CPF</th>
                                <th>Contato</th>
                                <th>Preferencial</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$patients): ?>
                                <tr><td class="text-muted" colspan="5">Nenhum paciente cadastrado.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($patients as $patient): ?>
                                <tr>
                                    <td><?= e($patient['nome']) ?></td>
                                    <td><?= e($patient['cpf'] ?? '-') ?></td>
                                    <td>
                                        <div><?= e($patient['telefone'] ?? '-') ?></div>
                                        <small class="text-muted"><?= e($patient['email'] ?? '') ?></small>
                                    </td>
                                    <td><?= $patient['preferencial'] ? '<span class="badge text-bg-warning">Sim</span>' : '<span class="badge text-bg-light">Não</span>' ?></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('pacientes/editar?id=' . $patient['id'])) ?>">Editar</a>
                                        <form class="d-inline" method="post" action="<?= e(url('pacientes/excluir')) ?>" onsubmit="return confirm('Excluir este paciente?')">
                                            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= e($patient['id']) ?>">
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
