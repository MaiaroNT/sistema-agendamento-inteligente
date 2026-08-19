<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="mb-4">
                <h1 class="h3 mb-1">Marcar Consulta</h1>
                <p class="text-muted mb-0">Escolha o paciente para ocupar o horário disponível.</p>
            </div>

            <div class="row g-4">
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Horário selecionado</strong>
                        </div>
                        <div class="card-body">
                            <dl class="mb-0">
                                <dt>Data</dt>
                                <dd><?= e(date('d/m/Y', strtotime($schedule['data_consulta']))) ?>, <?= e(substr($schedule['hora_inicio'], 0, 5)) ?> - <?= e(substr($schedule['hora_fim'], 0, 5)) ?></dd>
                                <dt>Médico</dt>
                                <dd><?= e($schedule['medico']) ?></dd>
                                <dt>Especialidade</dt>
                                <dd><?= e($schedule['especialidade']) ?></dd>
                                <dt>Unidade</dt>
                                <dd class="mb-0"><?= e($schedule['unidade']) ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8">
                    <form class="card" method="post" action="<?= e(url('agendamentos/salvar')) ?>">
                        <div class="card-body">
                            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="agenda_id" value="<?= e($schedule['id']) ?>">

                            <div class="mb-3">
                                <label class="form-label" for="paciente_id">Paciente</label>
                                <select class="form-select" id="paciente_id" name="paciente_id" required>
                                    <option value="">Selecione</option>
                                    <?php foreach ($patients as $patient): ?>
                                        <option value="<?= e($patient['id']) ?>">
                                            <?= e($patient['nome']) ?><?= $patient['telefone'] ? ' - ' . e($patient['telefone']) : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (!$patients): ?>
                                    <small class="text-muted">Cadastre um paciente antes de marcar consultas.</small>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="observacoes">Observações</label>
                                <textarea class="form-control" id="observacoes" name="observacoes" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="card-footer bg-white d-flex justify-content-end gap-2">
                            <a class="btn btn-outline-secondary" href="<?= e(url('agenda')) ?>">Cancelar</a>
                            <button class="btn btn-primary" type="submit">Confirmar consulta</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
