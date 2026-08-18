<main class="page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <?php if (!$offer): ?>
                    <div class="card">
                        <div class="card-body">
                            <h1 class="h4">Oferta nao encontrada</h1>
                            <p class="text-muted mb-0">A oferta informada não existe ou já expirou.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Oferta de vaga</strong>
                        </div>
                        <div class="card-body">
                            <h1 class="h4 mb-3">Ola, <?= e($offer['paciente']) ?></h1>
                            <p class="text-muted">Existe uma vaga disponivel compativel com sua solicitacao.</p>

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
                                <dt class="col-sm-4">Endereço</dt>
                                <dd class="col-sm-8">
                                    <?= e($offer['endereco'] ?? '-') ?>
                                    <?php if (!empty($offer['bairro']) || !empty($offer['cidade'])): ?>
                                        <span class="d-block text-muted"><?= e(trim(($offer['bairro'] ?? '') . ((!empty($offer['bairro']) && !empty($offer['cidade'])) ? ' - ' : '') . ($offer['cidade'] ?? ''))) ?></span>
                                    <?php endif; ?>
                                </dd>
                                <dt class="col-sm-4">Status</dt>
                                <dd class="col-sm-8"><span class="badge <?= e(status_badge_class($offer['status'])) ?>"><?= e($offer['status']) ?></span></dd>
                                <dt class="col-sm-4">Expira em</dt>
                                <dd class="col-sm-8"><?= e(date('d/m/Y H:i', strtotime($offer['expira_em']))) ?></dd>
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
