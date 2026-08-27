<main class="page-shell">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h1 class="h3 mb-1">Horários disponíveis</h1>
                <p class="text-muted mb-0">
                    <?= $viewMode === 'toda' ? 'Exibindo todos os horários disponíveis.' : 'Exibindo os próximos 7 dias com horários disponíveis.' ?>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-primary" href="<?= e(url('minhas-consultas')) ?>">Minhas consultas</a>
                <a class="btn btn-primary" href="<?= e(url('entrar-fila')) ?>">Entrar na fila de espera</a>
            </div>
        </div>

        <?php if (!($filters['data_consulta'] ?? '')): ?>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a class="btn btn-sm <?= $viewMode === 'proximos' ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('horarios')) ?>">Próximos 7 dias</a>
                <a class="btn btn-sm <?= $viewMode === 'toda' ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= e(url('horarios?visualizacao=toda')) ?>">Ver agenda completa</a>
            </div>
        <?php endif; ?>

        <form class="card mb-4" method="get" action="<?= e(url('horarios')) ?>">
            <div class="card-body">
                <input type="hidden" name="visualizacao" value="<?= e($viewMode) ?>">
                <div class="row g-3 align-items-end" data-linked-medico-especialidade>
                    <div class="col-md-3">
                        <label class="form-label" for="data_consulta">Data</label>
                        <input class="form-control" id="data_consulta" type="date" name="data_consulta" value="<?= e($filters['data_consulta'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="unidade_id">Clínica / unidade</label>
                        <select class="form-select" id="unidade_id" name="unidade_id">
                            <option value="">Todas</option>
                            <?php foreach ($units as $unit): ?>
                                <option value="<?= e($unit['id']) ?>" <?= (string) ($filters['unidade_id'] ?? '') === (string) $unit['id'] ? 'selected' : '' ?>>
                                    <?= e($unit['nome']) ?><?= !empty($unit['cidade']) ? ' - ' . e($unit['cidade']) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="especialidade_id">Especialidade</label>
                        <select class="form-select" id="especialidade_id" name="especialidade_id" data-specialty-select>
                            <option value="">Todas</option>
                            <?php foreach ($specialties as $specialty): ?>
                                <option value="<?= e($specialty['id']) ?>" <?= (string) ($filters['especialidade_id'] ?? '') === (string) $specialty['id'] ? 'selected' : '' ?>>
                                    <?= e($specialty['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="medico_id">Médico</label>
                        <select class="form-select" id="medico_id" name="medico_id" data-doctor-select>
                            <option value="">Todos</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?= e($doctor['id']) ?>" data-specialties="<?= e($doctor['especialidade_ids'] ?? '') ?>" <?= (string) ($filters['medico_id'] ?? '') === (string) $doctor['id'] ? 'selected' : '' ?>>
                                    <?= e($doctor['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-1 d-grid">
                        <button class="btn btn-primary" type="submit">Buscar</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="row g-3">
            <?php if (!$schedules): ?>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                    <h2 class="h5 mb-1">Nenhum horário encontrado</h2>
                                <p class="text-muted mb-0">Você pode entrar na fila de espera para ser chamado quando surgir uma vaga compatível.</p>
                            </div>
                            <a class="btn btn-primary" href="<?= e(url('entrar-fila')) ?>">Entrar na fila de espera</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php foreach ($schedules as $schedule): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between gap-3 mb-3">
                                <div>
                                    <h2 class="h5 mb-1"><?= e($schedule['especialidade']) ?></h2>
                                    <p class="text-muted mb-0"><?= e($schedule['medico']) ?></p>
                                </div>
                                <span class="badge text-bg-success align-self-start">Disponível</span>
                            </div>

                            <dl class="row small mb-0">
                                <dt class="col-5">Data</dt>
                                <dd class="col-7"><?= e(date('d/m/Y', strtotime($schedule['data_consulta']))) ?></dd>
                                <dt class="col-5">Horário</dt>
                                <dd class="col-7"><?= e(substr($schedule['hora_inicio'], 0, 5)) ?> - <?= e(substr($schedule['hora_fim'], 0, 5)) ?></dd>
                                <dt class="col-5">Unidade</dt>
                                <dd class="col-7">
                                    <?= e($schedule['unidade']) ?>
                                    <?php if (!empty($schedule['endereco'])): ?>
                                        <span class="d-block text-muted"><?= e($schedule['endereco']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($schedule['bairro']) || !empty($schedule['cidade'])): ?>
                                        <span class="d-block text-muted"><?= e(trim(($schedule['bairro'] ?? '') . ((!empty($schedule['bairro']) && !empty($schedule['cidade'])) ? ' - ' : '') . ($schedule['cidade'] ?? ''))) ?></span>
                                    <?php endif; ?>
                                </dd>
                                <dt class="col-5">Sala</dt>
                                <dd class="col-7"><?= e($schedule['sala'] ?? '-') ?></dd>
                            </dl>
                        </div>
                        <div class="card-footer bg-white">
                            <a class="btn btn-primary w-100" href="<?= e(url('agendar?agenda_id=' . $schedule['id'])) ?>">Solicitar agendamento</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
