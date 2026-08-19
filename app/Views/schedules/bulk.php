<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Gerar Horários</h1>
                    <p class="text-muted mb-0">Crie vários horários de atendimento em blocos de 30 ou 60 minutos.</p>
                </div>
                <a class="btn btn-outline-secondary" href="<?= e(url('agenda')) ?>">Voltar para agenda</a>
            </div>

            <form class="card" method="post" action="<?= e(url('agenda/gerar')) ?>">
                <div class="card-body">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="row g-4">
                        <div class="col-xl-6">
                            <h2 class="h6 text-uppercase text-muted mb-3">Atendimento</h2>
                            <div class="row g-3" data-linked-medico-especialidade>
                                <div class="col-md-6">
                                    <label class="form-label" for="medico_id">Médico</label>
                                    <select class="form-select" id="medico_id" name="medico_id" required data-doctor-select>
                                        <option value="">Selecione</option>
                                        <?php foreach ($doctors as $doctor): ?>
                                            <option value="<?= e($doctor['id']) ?>" data-specialties="<?= e($doctor['especialidade_ids'] ?? '') ?>" <?= (string) old('medico_id') === (string) $doctor['id'] ? 'selected' : '' ?>>
                                                <?= e($doctor['nome']) ?> - <?= e($doctor['crm']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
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
                                <div class="col-12">
                                    <label class="form-label" for="unidade_id">Unidade</label>
                                    <select class="form-select" id="unidade_id" name="unidade_id" required>
                                        <option value="">Selecione</option>
                                        <?php foreach ($units as $unit): ?>
                                            <option value="<?= e($unit['id']) ?>" <?= (string) old('unidade_id') === (string) $unit['id'] ? 'selected' : '' ?>>
                                                <?= e($unit['nome']) ?><?= $unit['sala'] ? ' - ' . e($unit['sala']) : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <h2 class="h6 text-uppercase text-muted mb-3">Periodo e repeticao</h2>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="data_inicio">Data inicial</label>
                                    <input class="form-control" id="data_inicio" type="date" name="data_inicio" value="<?= e(old('data_inicio', date('Y-m-d'))) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="data_fim">Data final</label>
                                    <input class="form-control" id="data_fim" type="date" name="data_fim" value="<?= e(old('data_fim', date('Y-m-d'))) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="hora_inicio">Inicio</label>
                                    <input class="form-control" id="hora_inicio" type="time" name="hora_inicio" value="<?= e(old('hora_inicio', '08:00')) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="hora_fim">Fim</label>
                                    <input class="form-control" id="hora_fim" type="time" name="hora_fim" value="<?= e(old('hora_fim', '12:00')) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="duracao">Duração da consulta</label>
                                    <select class="form-select" id="duracao" name="duracao" required>
                                        <?php foreach ([30, 60] as $minutes): ?>
                                            <option value="<?= e($minutes) ?>" <?= (int) old('duracao', 30) === $minutes ? 'selected' : '' ?>><?= e($minutes) ?> min</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Dias da semana</label>
                                    <div class="weekday-grid">
                                        <?php
                                            $days = [1 => 'Seg', 2 => 'Ter', 3 => 'Qua', 4 => 'Qui', 5 => 'Sex', 6 => 'Sab', 7 => 'Dom'];
                                            $selectedDays = array_map('intval', (array) old('dias_semana', [1, 2, 3, 4, 5]));
                                        ?>
                                        <?php foreach ($days as $number => $label): ?>
                                            <input class="btn-check" id="dia_<?= e($number) ?>" type="checkbox" name="dias_semana[]" value="<?= e($number) ?>" <?= in_array($number, $selectedDays, true) ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-primary" for="dia_<?= e($number) ?>"><?= e($label) ?></label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a class="btn btn-outline-secondary" href="<?= e(url('agenda')) ?>">Cancelar</a>
                    <button class="btn btn-primary" type="submit">Gerar horários</button>
                </div>
            </form>
        </main>
    </div>
</div>
