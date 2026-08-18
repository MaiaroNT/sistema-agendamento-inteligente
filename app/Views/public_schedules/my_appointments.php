<main class="page-shell">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h1 class="h3 mb-1">Minhas consultas</h1>
                    <p class="text-muted mb-0">Informe seu CPF para consultar agendamentos, acompanhar a fila de espera e cancelar solicitações ativas.</p>
                </div>

                <form class="card" method="get" action="<?= e(url('minhas-consultas')) ?>">
                    <div class="card-body">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label" for="cpf">CPF</label>
                                <input class="form-control form-control-lg" id="cpf" name="cpf" value="<?= e($cpf) ?>" placeholder="Digite seu CPF" required>
                            </div>
                            <div class="col-md-4 d-grid">
                                <button class="btn btn-primary btn-lg" type="submit">Buscar</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($searched): ?>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <?php if (!$appointments && !$waitlistItems): ?>
                        <div class="card">
                            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div>
                                    <h2 class="h5 mb-1">Nenhum registro encontrado</h2>
                                    <p class="text-muted mb-0">Verifique o CPF informado, consulte os horários disponíveis ou entre na fila de espera.</p>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-outline-primary" href="<?= e(url('horarios')) ?>">Ver horários</a>
                                    <a class="btn btn-primary" href="<?= e(url('entrar-fila')) ?>">Entrar na fila</a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php if ($appointments): ?>
                            <section class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h2 class="h5 mb-0">Consultas</h2>
                                    <span class="badge text-bg-light text-dark border"><?= e(count($appointments)) ?> registro(s)</span>
                                </div>

                                <div class="appointment-list">
                                    <?php foreach ($appointments as $appointment): ?>
                                        <article class="appointment-item">
                                            <div class="appointment-date">
                                                <strong><?= e(date('d/m', strtotime($appointment['data_consulta']))) ?></strong>
                                                <span><?= e(substr($appointment['hora_inicio'], 0, 5)) ?></span>
                                            </div>

                                            <div class="appointment-main">
                                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                    <h2 class="h5 mb-0"><?= e($appointment['especialidade']) ?></h2>
                                                    <span class="badge <?= e(status_badge_class($appointment['agendamento_status'])) ?>">
                                                        <?= e(status_label($appointment['agendamento_status'])) ?>
                                                    </span>
                                                </div>
                                                <p class="text-muted mb-2">
                                                    <?= e($appointment['medico']) ?> · <?= e($appointment['unidade']) ?>
                                                    <?= $appointment['sala'] ? ' · ' . e($appointment['sala']) : '' ?>
                                                </p>
                                                <dl class="row small mb-0">
                                                    <dt class="col-sm-3">Paciente</dt>
                                                    <dd class="col-sm-9"><?= e($appointment['paciente']) ?></dd>
                                                    <dt class="col-sm-3">Data completa</dt>
                                                    <dd class="col-sm-9"><?= e(date('d/m/Y', strtotime($appointment['data_consulta']))) ?>, <?= e(substr($appointment['hora_inicio'], 0, 5)) ?> - <?= e(substr($appointment['hora_fim'], 0, 5)) ?></dd>
                                                    <dt class="col-sm-3">Endereço</dt>
                                                    <dd class="col-sm-9">
                                                        <?= e($appointment['endereco'] ?? '-') ?>
                                                        <?php if (!empty($appointment['bairro']) || !empty($appointment['cidade'])): ?>
                                                            <span class="d-block text-muted"><?= e(trim(($appointment['bairro'] ?? '') . ((!empty($appointment['bairro']) && !empty($appointment['cidade'])) ? ' - ' : '') . ($appointment['cidade'] ?? ''))) ?></span>
                                                        <?php endif; ?>
                                                    </dd>
                                                </dl>
                                            </div>

                                            <div class="appointment-actions">
                                                <?php if ($appointment['agendamento_status'] === 'agendado'): ?>
                                                    <form method="post" action="<?= e(url('minhas-consultas/cancelar')) ?>" onsubmit="return confirm('Deseja cancelar esta consulta?')">
                                                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                        <input type="hidden" name="cpf" value="<?= e($cpf) ?>">
                                                        <input type="hidden" name="agendamento_id" value="<?= e($appointment['id']) ?>">
                                                        <button class="btn btn-outline-danger" type="submit">Cancelar</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-muted small">Sem ação disponível</span>
                                                <?php endif; ?>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>

                        <?php if ($waitlistItems): ?>
                            <section>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h2 class="h5 mb-0">Fila de espera</h2>
                                    <span class="badge text-bg-light text-dark border"><?= e(count($waitlistItems)) ?> registro(s)</span>
                                </div>

                                <div class="appointment-list">
                                    <?php foreach ($waitlistItems as $item): ?>
                                        <article class="appointment-item">
                                            <div class="appointment-date">
                                                <strong><?= e(date('d/m', strtotime($item['data_desejada']))) ?></strong>
                                                <span>Fila</span>
                                            </div>

                                            <div class="appointment-main">
                                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                    <h2 class="h5 mb-0"><?= e($item['especialidade']) ?></h2>
                                                    <span class="badge <?= e(status_badge_class($item['status'])) ?>">
                                                        <?= e(status_label($item['status'])) ?>
                                                    </span>
                                                </div>
                                                <p class="text-muted mb-2">
                                                    <?= e($item['medico'] ?? 'Qualquer médico compatível') ?>
                                                </p>
                                                <dl class="row small mb-0">
                                                    <dt class="col-sm-3">Paciente</dt>
                                                    <dd class="col-sm-9"><?= e($item['paciente']) ?></dd>
                                                    <dt class="col-sm-3">Período desejado</dt>
                                                    <dd class="col-sm-9">
                                                        A partir de <?= e(date('d/m/Y', strtotime($item['data_desejada']))) ?>
                                                        <?php if (!empty($item['data_limite'])): ?>
                                                            <span class="d-block text-muted">Até <?= e(date('d/m/Y', strtotime($item['data_limite']))) ?></span>
                                                        <?php endif; ?>
                                                    </dd>
                                                    <dt class="col-sm-3">Prioridade</dt>
                                                    <dd class="col-sm-9"><?= $item['preferencial'] ? 'Preferencial' : 'Comum' ?></dd>
                                                </dl>
                                            </div>

                                            <div class="appointment-actions">
                                                <?php if (in_array($item['status'], ['aguardando', 'ofertado'], true)): ?>
                                                    <form method="post" action="<?= e(url('minhas-consultas/fila/cancelar')) ?>" onsubmit="return confirm('Deseja sair da fila de espera?')">
                                                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                        <input type="hidden" name="cpf" value="<?= e($cpf) ?>">
                                                        <input type="hidden" name="fila_id" value="<?= e($item['id']) ?>">
                                                        <button class="btn btn-outline-danger" type="submit">Sair da fila</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-muted small">Sem ação disponível</span>
                                                <?php endif; ?>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
