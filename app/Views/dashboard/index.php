<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Painel Administrativo</h1>
                    <p class="text-muted mb-0">Resumo operacional da clínica e ponto de partida para a rotina de atendimento.</p>
                </div>
                <span class="badge badge-soft px-3 py-2"><?= e($user['perfil'] ?? 'usuário') ?></span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <span class="text-muted small">Pacientes</span>
                            <div class="display-6 fw-semibold"><?= e($counters['pacientes']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <span class="text-muted small">Médicos</span>
                            <div class="display-6 fw-semibold"><?= e($counters['medicos']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <span class="text-muted small">Horários livres</span>
                            <div class="display-6 fw-semibold"><?= e($counters['agendas_disponiveis']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <span class="text-muted small">Fila aguardando</span>
                            <div class="display-6 fw-semibold"><?= e($counters['fila_aguardando']) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <strong>Próximas consultas</strong>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Paciente</th>
                                <th>Médico</th>
                                <th>Especialidade</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$appointments): ?>
                                <tr>
                                    <td class="text-muted" colspan="5">Nenhuma consulta cadastrada ainda.</td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($appointments as $appointment): ?>
                                <tr>
                                    <td><?= e(date('d/m/Y', strtotime($appointment['data_consulta']))) ?> <?= e(substr($appointment['hora_inicio'], 0, 5)) ?></td>
                                    <td><?= e($appointment['paciente']) ?></td>
                                    <td><?= e($appointment['medico']) ?></td>
                                    <td><?= e($appointment['especialidade']) ?></td>
                                    <td><span class="badge <?= e(status_badge_class($appointment['status'])) ?>"><?= e(status_label($appointment['status'])) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
