<div class="container-fluid">
    <div class="row">
        <?php require VIEW_PATH . '/partials/sidebar.php'; ?>

        <main class="col-lg-10 page-shell px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Painel Administrativo</h1>
                    <p class="text-muted mb-0">Resumo operacional da clinica e ponto de partida para os cadastros.</p>
                </div>
                <span class="badge badge-soft px-3 py-2"><?= e($user['perfil'] ?? 'usuario') ?></span>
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
                            <span class="text-muted small">Medicos</span>
                            <div class="display-6 fw-semibold"><?= e($counters['medicos']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <span class="text-muted small">Horarios livres</span>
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

            <div class="row g-4">
                <div class="col-xl-8">
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Proximas consultas</strong>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Paciente</th>
                                        <th>Medico</th>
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
                                            <td><span class="badge text-bg-secondary"><?= e($appointment['status']) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-header bg-white">
                            <strong>Arquitetura do MVP</strong>
                        </div>
                        <div class="card-body">
                            <ul class="text-muted mb-0">
                                <li>PHP puro com MVC simples.</li>
                                <li>PDO com prepared statements.</li>
                                <li>Rotas centralizadas em routes/web.php.</li>
                                <li>Controle de acesso por sessao e perfil.</li>
                                <li>Banco preparado para relatorios e fila inteligente.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
