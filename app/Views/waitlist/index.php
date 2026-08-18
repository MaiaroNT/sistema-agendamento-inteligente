<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Fila de Espera</h1>
                    <p class="text-muted mb-0">Processe vagas da agenda. A fila considera especialidade, médico, prioridade e atendimento a partir da data solicitada.</p>
                </div>
                <a class="btn btn-primary" href="<?= e(url('fila-espera/novo')) ?>">Nova entrada</a>
            </div>

            <div class="queue-summary mb-4">
                <div class="queue-summary-card">
                    <span>Pendentes</span>
                    <strong><?= e($offerSummary['pendente'] ?? 0) ?></strong>
                </div>
                <div class="queue-summary-card">
                    <span>Aceitas</span>
                    <strong><?= e($offerSummary['aceita'] ?? 0) ?></strong>
                </div>
                <div class="queue-summary-card">
                    <span>Recusadas</span>
                    <strong><?= e($offerSummary['recusada'] ?? 0) ?></strong>
                </div>
                <div class="queue-summary-card">
                    <span>Expiradas</span>
                    <strong><?= e($offerSummary['expirada'] ?? 0) ?></strong>
                </div>
            </div>

            <?php if (!empty($pendingOffers)): ?>
                <div class="card border-warning mb-4">
                    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <strong>Chamadas em andamento</strong>
                            <div class="text-muted small">Enquanto o prazo estiver ativo, a mesma vaga não chama outro paciente.</div>
                        </div>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('fila-espera')) ?>">Atualizar</a>
                    </div>
                    <div class="queue-call-list">
                        <?php foreach ($pendingOffers as $offer): ?>
                            <?php $secondsLeft = (int) ($offer['segundos_restantes'] ?? 0); ?>
                            <article class="queue-call-item">
                                <div>
                                    <span class="badge text-bg-warning mb-2">Aguardando resposta</span>
                                    <h2 class="h6 mb-1"><?= e($offer['paciente']) ?></h2>
                                    <p class="text-muted small mb-0"><?= e($offer['telefone'] ?: $offer['email'] ?: 'Contato não informado') ?></p>
                                </div>
                                <div>
                                    <span class="text-muted small d-block">Vaga ofertada</span>
                                    <strong><?= e(date('d/m/Y', strtotime($offer['data_consulta']))) ?> às <?= e(substr($offer['hora_inicio'], 0, 5)) ?></strong>
                                    <span class="text-muted small d-block"><?= e($offer['medico']) ?> / <?= e($offer['especialidade']) ?></span>
                                </div>
                                <div>
                                    <span class="text-muted small d-block">Enviado em</span>
                                    <strong><?= e(date('d/m/Y H:i', strtotime($offer['criado_em']))) ?></strong>
                                    <span class="text-muted small d-block">Expira em <?= e(date('d/m/Y H:i', strtotime($offer['expira_em']))) ?></span>
                                </div>
                                <div class="queue-call-countdown">
                                    <span class="text-muted small d-block">Tempo restante</span>
                                    <strong data-countdown-seconds="<?= e($secondsLeft) ?>">
                                        <?= $secondsLeft > 0 ? e(ceil($secondsLeft / 60) . ' min') : 'Expirando' ?>
                                    </strong>
                                    <a class="btn btn-sm btn-outline-primary mt-2" href="<?= e(url('oferta?token=' . $offer['token'])) ?>" target="_blank">Abrir oferta</a>
                                </div>
                                <?php if (!empty($offer['mensagem_simulada'])): ?>
                                    <details class="queue-message">
                                        <summary>Mensagem simulada enviada ao paciente</summary>
                                        <pre><?= e($offer['mensagem_simulada']) ?></pre>
                                    </details>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-xl-7">
                    <div class="card">
                        <div class="card-header bg-white border-bottom-0">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <strong>Pacientes na fila</strong>
                                    <div class="text-muted small">Use os filtros para localizar solicitações rapidamente.</div>
                                </div>
                                <span class="badge text-bg-light text-dark border"><?= e(count($items)) ?> registro(s)</span>
                            </div>
                        </div>
                        <div class="card-body border-top">
                            <form method="get" action="<?= e(url('fila-espera')) ?>">
                                <div class="row g-3 align-items-end">
                                    <div class="col-lg-6">
                                        <label class="form-label" for="q">Paciente</label>
                                        <input class="form-control" id="q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Nome, CPF, e-mail ou telefone">
                                    </div>
                                    <div class="col-lg-3">
                                        <label class="form-label" for="status">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="">Todos</option>
                                            <?php foreach (['aguardando', 'ofertado', 'agendado', 'vencido', 'cancelado'] as $status): ?>
                                                <option value="<?= e($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>>
                                                    <?= e(status_label($status)) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-3">
                                        <label class="form-label" for="preferencial">Prioridade</label>
                                        <select class="form-select" id="preferencial" name="preferencial">
                                            <option value="">Todas</option>
                                            <option value="1" <?= ($filters['preferencial'] ?? '') === '1' ? 'selected' : '' ?>>Preferenciais</option>
                                            <option value="0" <?= ($filters['preferencial'] ?? '') === '0' ? 'selected' : '' ?>>Comuns</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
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
                                    <div class="col-lg-4">
                                        <label class="form-label" for="medico_id">Médico desejado</label>
                                        <select class="form-select" id="medico_id" name="medico_id">
                                            <option value="">Todos</option>
                                            <?php foreach ($doctors as $doctor): ?>
                                                <option value="<?= e($doctor['id']) ?>" <?= (string) ($filters['medico_id'] ?? '') === (string) $doctor['id'] ? 'selected' : '' ?>>
                                                    <?= e($doctor['nome']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-2">
                                        <label class="form-label" for="data_inicio">A partir de</label>
                                        <input class="form-control" id="data_inicio" type="date" name="data_inicio" value="<?= e($filters['data_inicio'] ?? '') ?>">
                                    </div>
                                    <div class="col-lg-2">
                                        <label class="form-label" for="data_fim">Até</label>
                                        <input class="form-control" id="data_fim" type="date" name="data_fim" value="<?= e($filters['data_fim'] ?? '') ?>">
                                    </div>
                                    <div class="col-12 d-flex justify-content-end gap-2">
                                        <a class="btn btn-outline-secondary" href="<?= e(url('fila-espera')) ?>">Limpar</a>
                                        <button class="btn btn-primary" type="submit">Filtrar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Preferência</th>
                                        <th>Atendimento</th>
                                        <th>Status</th>
                                        <th class="text-end">Ações</th>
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
                                                <small class="text-muted"><?= e($item['medico'] ?? 'Aceita médico compatível') ?></small>
                                            </td>
                                            <td>
                                                A partir de <?= e(date('d/m/Y', strtotime($item['data_desejada']))) ?><br>
                                                <?php if (!empty($item['data_limite'])): ?>
                                                    <small class="text-muted d-block">Até <?= e(date('d/m/Y', strtotime($item['data_limite']))) ?></small>
                                                <?php endif; ?>
                                                <small class="text-muted">
                                                    <?= $item['hora_inicio'] || $item['hora_fim']
                                                        ? e(($item['hora_inicio'] ? substr($item['hora_inicio'], 0, 5) : 'Livre') . ' - ' . ($item['hora_fim'] ? substr($item['hora_fim'], 0, 5) : 'Livre'))
                                                        : 'Qualquer horário da agenda' ?>
                                                </small>
                                            </td>
                                            <td><span class="badge <?= e(status_badge_class($item['status'])) ?>"><?= e(status_label($item['status'])) ?></span></td>
                                            <td class="text-end">
                                                <?php if ($item['status'] === 'aguardando'): ?>
                                                    <form method="post" action="<?= e(url('fila-espera/cancelar')) ?>" onsubmit="return confirm('Remover paciente da fila?')">
                                                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                                        <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                                        <button class="btn btn-sm btn-outline-danger" type="submit">Cancelar</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-muted small">Sem ação</span>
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
                            <strong>Histórico de chamadas</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Tipo/Vaga</th>
                                        <th>Status</th>
                                        <th>Link</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$closedOffers): ?>
                                        <tr><td class="text-muted" colspan="4">Nenhuma chamada finalizada até o momento.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($closedOffers as $offer): ?>
                                        <tr>
                                            <td><?= e($offer['paciente']) ?></td>
                                            <td>
                                                <span class="badge text-bg-light text-dark border mb-1">
                                                    <?= e(offer_type_label($offer['tipo'] ?? 'fila_espera')) ?>
                                                </span><br>
                                                <?= e(date('d/m/Y', strtotime($offer['data_consulta']))) ?>
                                                <?= e(substr($offer['hora_inicio'], 0, 5)) ?><br>
                                                <small class="text-muted"><?= e($offer['medico']) ?></small>
                                                <small class="d-block text-muted">Chamado: <?= e(date('d/m/Y H:i', strtotime($offer['criado_em']))) ?></small>
                                            </td>
                                            <td><span class="badge <?= e(status_badge_class($offer['status'])) ?>"><?= e(status_label($offer['status'])) ?></span></td>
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
