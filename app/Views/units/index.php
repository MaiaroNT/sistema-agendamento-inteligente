<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Unidades</h1>
                    <p class="text-muted mb-0">Clínicas, consultórios e locais de atendimento usados na agenda.</p>
                </div>
                <a class="btn btn-primary" href="<?= e(url('unidades/novo')) ?>">Nova unidade</a>
            </div>

            <form class="card filter-card mb-4" method="get" action="<?= e(url('unidades')) ?>">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-7">
                            <label class="form-label" for="q">Buscar</label>
                            <input class="form-control" id="q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Nome, sala, endereço, bairro, cidade ou telefone">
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
                            <a class="btn btn-outline-secondary w-100" href="<?= e(url('unidades')) ?>">Limpar</a>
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
                                <th>Clínica/unidade</th>
                                <th>Endereço</th>
                                <th>Contato</th>
                                <th>Status</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$units): ?>
                                <tr><td class="text-muted" colspan="5">Nenhuma unidade cadastrada.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($units as $unit): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e($unit['nome']) ?></div>
                                        <span class="text-muted small"><?= e($unit['sala'] ?? 'Sem sala informada') ?></span>
                                    </td>
                                    <td>
                                        <div><?= e($unit['endereco'] ?? '-') ?></div>
                                        <span class="text-muted small">
                                            <?= e(trim(($unit['bairro'] ?? '') . (($unit['bairro'] ?? '') && ($unit['cidade'] ?? '') ? ' - ' : '') . ($unit['cidade'] ?? '')) ?: '-') ?>
                                        </span>
                                    </td>
                                    <td><?= e($unit['telefone'] ?? '-') ?></td>
                                    <td><span class="badge <?= e(status_badge_class($unit['status'])) ?>"><?= e(status_label($unit['status'])) ?></span></td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('unidades/editar?id=' . $unit['id'])) ?>">Editar</a>
                                        <form class="d-inline" method="post" action="<?= e(url('unidades/excluir')) ?>" onsubmit="return confirm('Excluir esta unidade?')">
                                            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= e($unit['id']) ?>">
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
