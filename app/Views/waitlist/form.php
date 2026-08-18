<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="mb-4">
                <h1 class="h3 mb-1"><?= e($title) ?></h1>
                <p class="text-muted mb-0">Informe paciente, especialidade e a partir de qual data ele deseja atendimento. Os horários ofertados seguem a agenda cadastrada do médico.</p>
            </div>

            <form class="card" method="post" action="<?= e(url($action)) ?>">
                <div class="card-body">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="row g-3" data-linked-medico-especialidade>
                        <div class="col-md-6">
                            <label class="form-label" for="paciente_id">Paciente</label>
                            <select class="form-select" id="paciente_id" name="paciente_id" required>
                                <option value="">Selecione</option>
                                <?php foreach ($patients as $patient): ?>
                                    <option value="<?= e($patient['id']) ?>" <?= (string) old('paciente_id') === (string) $patient['id'] ? 'selected' : '' ?>>
                                        <?= e($patient['nome']) ?><?= $patient['preferencial'] ? ' - preferencial' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="especialidade_id">Especialidade</label>
                            <select class="form-select" id="especialidade_id" name="especialidade_id" required data-specialty-select>
                                <option value="">Selecione</option>
                                <?php foreach ($specialties as $specialty): ?>
                                    <option value="<?= e($specialty['id']) ?>" <?= (string) old('especialidade_id') === (string) $specialty['id'] ? 'selected' : '' ?>>
                                        <?= e($specialty['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="medico_id">Médico desejado</label>
                            <select class="form-select" id="medico_id" name="medico_id" data-doctor-select>
                                <option value="">Qualquer médico</option>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?= e($doctor['id']) ?>" data-specialties="<?= e($doctor['especialidade_ids'] ?? '') ?>" <?= (string) old('medico_id') === (string) $doctor['id'] ? 'selected' : '' ?>>
                                        <?= e($doctor['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="data_desejada">Atendimento a partir de</label>
                            <input class="form-control" id="data_desejada" type="date" name="data_desejada" value="<?= e(old('data_desejada')) ?>" required>
                            <small class="text-muted">O paciente poderá ser chamado para esta data ou para datas posteriores compatíveis.</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="data_limite">Atendimento até</label>
                            <input class="form-control" id="data_limite" type="date" name="data_limite" value="<?= e(old('data_limite')) ?>">
                            <small class="text-muted">Opcional. Após essa data, a solicitação vence automaticamente.</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="prioridade_manual">Prioridade manual</label>
                            <input class="form-control" id="prioridade_manual" type="number" name="prioridade_manual" value="<?= e(old('prioridade_manual', 0)) ?>" min="0">
                        </div>
                        <div class="col-12" data-doctor-flexibility>
                            <div class="form-check">
                                <input class="form-check-input" id="aceita_outro_medico" type="checkbox" name="aceita_outro_medico" value="1" <?= old('aceita_outro_medico') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="aceita_outro_medico">Se este médico não tiver vaga, aceita outro da mesma especialidade</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a class="btn btn-outline-secondary" href="<?= e(url('fila-espera')) ?>">Cancelar</a>
                    <button class="btn btn-primary" type="submit">Salvar</button>
                </div>
            </form>
        </main>
    </div>
</div>
