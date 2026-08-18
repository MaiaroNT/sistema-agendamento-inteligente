<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="mb-4">
                <h1 class="h3 mb-1"><?= e($title) ?></h1>
                <p class="text-muted mb-0">Use esta tela para ajustar um horário específico de 30 ou 60 minutos. Para criar vários, use a geração em lote.</p>
            </div>

            <form class="card" method="post" action="<?= e(url($action)) ?>">
                <div class="card-body">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="row g-3" data-linked-medico-especialidade>
                        <div class="col-md-4">
                            <label class="form-label" for="medico_id">Médico</label>
                            <select class="form-select" id="medico_id" name="medico_id" required data-doctor-select>
                                <option value="">Selecione</option>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?= e($doctor['id']) ?>" data-specialties="<?= e($doctor['especialidade_ids'] ?? '') ?>" <?= (string) old('medico_id', $schedule['medico_id'] ?? '') === (string) $doctor['id'] ? 'selected' : '' ?>>
                                        <?= e($doctor['nome']) ?> - <?= e($doctor['crm']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="especialidade_id">Especialidade</label>
                            <select class="form-select" id="especialidade_id" name="especialidade_id" required data-specialty-select>
                                <option value="">Selecione</option>
                                <?php foreach ($specialties as $specialty): ?>
                                    <option value="<?= e($specialty['id']) ?>" <?= (string) old('especialidade_id', $schedule['especialidade_id'] ?? '') === (string) $specialty['id'] ? 'selected' : '' ?>>
                                        <?= e($specialty['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="unidade_id">Unidade</label>
                            <select class="form-select" id="unidade_id" name="unidade_id" required>
                                <option value="">Selecione</option>
                                <?php foreach ($units as $unit): ?>
                                    <option value="<?= e($unit['id']) ?>" <?= (string) old('unidade_id', $schedule['unidade_id'] ?? '') === (string) $unit['id'] ? 'selected' : '' ?>>
                                        <?= e($unit['nome']) ?><?= $unit['sala'] ? ' - ' . e($unit['sala']) : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="data_consulta">Data</label>
                            <input class="form-control" id="data_consulta" type="date" name="data_consulta" value="<?= e(old('data_consulta', $schedule['data_consulta'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="hora_inicio">Inicio</label>
                            <input class="form-control" id="hora_inicio" type="time" name="hora_inicio" value="<?= e(substr(old('hora_inicio', $schedule['hora_inicio'] ?? ''), 0, 5)) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="hora_fim">Fim</label>
                            <input class="form-control" id="hora_fim" type="time" name="hora_fim" value="<?= e(substr(old('hora_fim', $schedule['hora_fim'] ?? ''), 0, 5)) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="status">Status</label>
                            <?php $status = old('status', $schedule['status'] ?? 'disponivel'); ?>
                            <select class="form-select" id="status" name="status">
                                <option value="disponivel" <?= $status === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
                                <option value="cancelado" <?= $status === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                <option value="concluido" <?= $status === 'concluido' ? 'selected' : '' ?>>Concluído</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a class="btn btn-outline-secondary" href="<?= e(url('agenda')) ?>">Cancelar</a>
                    <a class="btn btn-outline-primary" href="<?= e(url('agenda/gerar')) ?>">Gerar em lote</a>
                    <button class="btn btn-primary" type="submit">Salvar</button>
                </div>
            </form>
        </main>
    </div>
</div>
