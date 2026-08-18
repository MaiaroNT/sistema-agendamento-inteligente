<main class="page-shell">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h1 class="h3 mb-1">Minhas consultas</h1>
                    <p class="text-muted mb-0">Informe seu CPF para consultar seus agendamentos e cancelar uma consulta ativa.</p>
                </div>

                <form class="card" method="get" action="<?= e(url('minhas-consultas')) ?>">
                    <div class="card-body">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label" for="cpf">CPF</label>
                                <input class="form-control form-control-lg" id="cpf" name="cpf" value="<?= e($cpf) ?>" placeholder="Digite seu CPF" required>
                            </div>
                            <div class="col-md-4 d-grid">
                                <button class="btn btn-primary btn-lg" type="submit">Buscar consultas</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($searched): ?>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <?php if (!$appointments): ?>
                        <div class="card">
                            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div>
                                    <h2 class="h5 mb-1">Nenhuma consulta encontrada</h2>
                                    <p class="text-muted mb-0">Verifique o CPF informado ou consulte os horários disponíveis.</p>
                                </div>
                                <a class="btn btn-outline-primary" href="<?= e(url('horarios')) ?>">Ver horários</a>
                            </div>
                        </div>
                    <?php else: ?>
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
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
