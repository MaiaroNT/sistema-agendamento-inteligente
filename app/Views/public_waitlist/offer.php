<main class="page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <?php if (!$offer): ?>
                    <div class="card">
                        <div class="card-body">
                            <h1 class="h4">Oferta não encontrada</h1>
                            <p class="text-muted mb-0">A oferta informada não existe ou já expirou.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <?php $minutesLeft = (int) ceil(((int) ($offer['segundos_restantes'] ?? 0)) / 60); ?>
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Oferta de vaga</strong>
                        </div>
                        <div class="card-body">
                            <h1 class="h4 mb-3">Olá, <?= e($offer['paciente']) ?></h1>
                            <?php if (($offer['tipo'] ?? 'fila_espera') === 'antecipacao'): ?>
                                <p class="text-muted">Existe uma vaga disponível para antecipar sua consulta.</p>
                            <?php else: ?>
                                <p class="text-muted">Existe uma vaga disponível compatível com sua solicitação.</p>
                            <?php endif; ?>

                            <dl class="row mb-0">
                                <dt class="col-sm-4">Data</dt>
                                <dd class="col-sm-8"><?= e(date('d/m/Y', strtotime($offer['data_consulta']))) ?></dd>
                                <dt class="col-sm-4">Horário</dt>
                                <dd class="col-sm-8"><?= e(substr($offer['hora_inicio'], 0, 5)) ?> - <?= e(substr($offer['hora_fim'], 0, 5)) ?></dd>
                                <dt class="col-sm-4">Médico</dt>
                                <dd class="col-sm-8"><?= e($offer['medico']) ?></dd>
                                <dt class="col-sm-4">Especialidade</dt>
                                <dd class="col-sm-8"><?= e($offer['especialidade']) ?></dd>
                                <dt class="col-sm-4">Unidade</dt>
                                <dd class="col-sm-8"><?= e($offer['unidade']) ?></dd>
                                <?php if (($offer['tipo'] ?? 'fila_espera') === 'antecipacao' && !empty($offer['data_original'])): ?>
                                    <dt class="col-sm-4">Consulta atual</dt>
                                    <dd class="col-sm-8"><?= e(date('d/m/Y', strtotime($offer['data_original']))) ?> <?= e(substr($offer['hora_original'], 0, 5)) ?></dd>
                                <?php endif; ?>
                                <dt class="col-sm-4">Endereço</dt>
                                <dd class="col-sm-8">
                                    <?= e($offer['endereco'] ?? '-') ?>
                                    <?php if (!empty($offer['bairro']) || !empty($offer['cidade'])): ?>
                                        <span class="d-block text-muted"><?= e(trim(($offer['bairro'] ?? '') . ((!empty($offer['bairro']) && !empty($offer['cidade'])) ? ' - ' : '') . ($offer['cidade'] ?? ''))) ?></span>
                                    <?php endif; ?>
                                </dd>
                                <dt class="col-sm-4">Status</dt>
                                <dd class="col-sm-8"><span class="badge <?= e(status_badge_class($offer['status'])) ?>"><?= e(status_label($offer['status'])) ?></span></dd>
                                <dt class="col-sm-4">Chamado em</dt>
                                <dd class="col-sm-8"><?= e(date('d/m/Y H:i', strtotime($offer['criado_em']))) ?></dd>
                                <dt class="col-sm-4">Responder até</dt>
                                <dd class="col-sm-8">
                                    <?= e(date('d/m/Y H:i', strtotime($offer['expira_em']))) ?>
                                    <?php if ($offer['status'] === 'pendente'): ?>
                                        <span class="d-block text-muted small">
                                            <span data-countdown-seconds="<?= e((int) ($offer['segundos_restantes'] ?? 0)) ?>">
                                                <?= $minutesLeft > 0 ? e($minutesLeft . ' min restantes') : 'Prazo finalizando' ?>
                                            </span>
                                        </span>
                                    <?php endif; ?>
                                </dd>
                            </dl>

                            <?php if ($offer['status'] === 'aceita' && !empty($offer['cpf'])): ?>
                                <div class="copy-box mt-4">
                                    <span>Consulta agendada</span>
                                    <a href="<?= e(url('minhas-consultas?cpf=' . urlencode($offer['cpf']))) ?>">Consultar pelo CPF</a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($offer['status'] === 'pendente'): ?>
                            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                                <form method="post" action="<?= e(url('oferta/recusar')) ?>">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="token" value="<?= e($offer['token']) ?>">
                                    <button class="btn btn-outline-danger" type="submit">Recusar</button>
                                </form>
                                <form method="post" action="<?= e(url('oferta/aceitar')) ?>">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="token" value="<?= e($offer['token']) ?>">
                                    <button class="btn btn-success" type="submit">Aceitar vaga</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
