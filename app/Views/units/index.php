<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Unidades</h1>
                    <p class="text-muted mb-0">Salas ou locais de atendimento usados na agenda.</p>
                </div>
                <a class="btn btn-primary" href="<?= e(url('unidades/novo')) ?>">Nova unidade</a>
            </div>

            <div class="card">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Sala</th>
                                <th>Endereco</th>
                                <th>Status</th>
                                <th class="text-end">Acoes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$units): ?>
                                <tr><td class="text-muted" colspan="5">Nenhuma unidade cadastrada.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($units as $unit): ?>
                                <tr>
                                    <td><?= e($unit['nome']) ?></td>
                                    <td><?= e($unit['sala'] ?? '-') ?></td>
                                    <td><?= e($unit['endereco'] ?? '-') ?></td>
                                    <td><span class="badge text-bg-secondary"><?= e($unit['status']) ?></span></td>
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
