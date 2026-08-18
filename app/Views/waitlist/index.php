<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Fila de Espera</h1>
                    <p class="text-muted mb-0">Processe vagas disponiveis e gere ofertas para pacientes compativeis.</p>
                </div>
                <a class="btn btn-primary" href="<?= e(url('fila-espera/novo')) ?>">Nova entrada</a>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <strong>Processar vaga disponivel</strong>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= e(url('fila-espera/processar')) ?>">
                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                        <div class="row g-3 align-items-end">
                            <div class="col-lg-9">
                                <label class="form-label" for="agenda_id">Horario disponivel</label>
                                <select class="form-select" id="agenda_id" name="agenda_id" required>
                                    <option value="">Selecione uma vaga</option>
                                    <?php foreach ($availableSchedules as $schedule): ?>
                                        <option value="<?= e($schedule['id']) ?>">
                                            <?= e(date('d/m/Y', strtotime($schedule['data_consulta']))) ?>
                                            <?= e(substr($schedule['hora_inicio'], 0, 5)) ?> -
                                            <?= e($schedule['medico']) ?> /
                                            <?= e($schedule['especialidade']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (!$availableSchedules): ?>
                                    <small class="text-muted">Nao ha horarios disponiveis no momento.</small>
                                <?php endif; ?>
                            </div>
                            <div class="col-lg-3 d-grid">
                                <button class="btn btn-success" type="submit">Processar fila</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-xl-7">
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Pacientes na fila</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Preferencia</th>
                                        <th>Data/Horario</th>
                                        <th>Status</th>
                                        <th class="text-end">Acoes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$items): ?>
                                        <tr><td class="text-muted" colspan="5">Nenhum paciente na fila.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td>
                                                <div><?= e($item['paciente']) ?></div>
                                                <small class="text-muted">
                                                    <?= $item['preferencial'] ? 'Preferencial' : 'Comum' ?>
                                                    <?= $item['telefone'] ? ' - ' . e($item['telefone']) : '' ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div><?= e($item['especialidade']) ?></div>
                                                <small class="text-muted"><?= e($item['medico'] ?? 'Aceita medico compativel') ?></small>
                                            </td>
                                            <td>
                                                <?= e(date('d/m/Y', strtotime($item['data_desejada']))) ?><br>
                                                <small class="text-muted">
                                                    <?= e($item['hora_inicio'] ? substr($item['hora_inicio'], 0, 5) : 'Livre') ?>
                                                    -
                                                    <?= e($item['hora_fim'] ? substr($item['hora_fim'], 0, 5) : 'Livre') ?>
                                                </small>
                                            </td>
                                            <td><span class="badge <?= e(status_badge_class($item['status'])) ?>"><?= e($item['status']) ?></span></td>
                                            <td class="text-end">
                                                <?php if ($item['status'] === 'aguardando'): ?>
                                                    <form method="post" action="<?= e(url('fila-espera/cancelar')) ?>" onsubmit="return confirm('Remover paciente da fila?')">
                                                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                        <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                                        <button class="btn btn-sm btn-outline-danger" type="submit">Cancelar</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-muted small">Sem acao</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5">
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Ofertas geradas</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Vaga</th>
                                        <th>Status</th>
                                        <th>Link</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$offers): ?>
                                        <tr><td class="text-muted" colspan="4">Nenhuma oferta gerada.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($offers as $offer): ?>
                                        <tr>
                                            <td><?= e($offer['paciente']) ?></td>
                                            <td>
                                                <?= e(date('d/m/Y', strtotime($offer['data_consulta']))) ?>
                                                <?= e(substr($offer['hora_inicio'], 0, 5)) ?><br>
                                                <small class="text-muted"><?= e($offer['medico']) ?></small>
                                            </td>
                                            <td><span class="badge <?= e(status_badge_class($offer['status'])) ?>"><?= e($offer['status']) ?></span></td>
                                            <td>
                                                <a class="btn btn-sm btn-outline-primary" href="<?= e(url('oferta?token=' . $offer['token'])) ?>" target="_blank">Abrir</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
