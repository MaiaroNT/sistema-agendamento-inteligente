<?php use App\Core\Auth; ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Sistema de Agendamento') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-primary" href="<?= e(url('/')) ?>">FilaClin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('horarios')) ?>">Marcar horário</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('minhas-consultas')) ?>">Minhas consultas</a></li>
                    <?php if (Auth::check()): ?>
                        <li class="nav-item d-lg-none"><a class="nav-link" href="<?= e(url('painel')) ?>">Painel administrativo</a></li>
                        <li class="nav-item d-lg-none"><a class="nav-link" href="<?= e(url('pacientes')) ?>">Pacientes</a></li>
                        <li class="nav-item d-lg-none"><a class="nav-link" href="<?= e(url('agenda')) ?>">Agenda</a></li>
                        <li class="nav-item d-lg-none"><a class="nav-link" href="<?= e(url('fila-espera')) ?>">Fila de espera</a></li>
                        <?php if ((Auth::user()['perfil'] ?? '') === 'administrador'): ?>
                            <li class="nav-item d-lg-none"><a class="nav-link" href="<?= e(url('medicos')) ?>">Médicos</a></li>
                            <li class="nav-item d-lg-none"><a class="nav-link" href="<?= e(url('relatorios/consultas')) ?>">Relatórios</a></li>
                            <li class="nav-item d-lg-none"><a class="nav-link" href="<?= e(url('usuarios')) ?>">Usuários</a></li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <?php if (Auth::check()): ?>
                    <?php
                        $adminPaths = ['painel', 'pacientes', 'agenda', 'agendamentos', 'fila-espera', 'medicos', 'especialidades', 'unidades', 'relatorios', 'usuarios'];
                        $showPanelButton = true;

                        foreach ($adminPaths as $adminPath) {
                            if (active_route($adminPath) === 'active') {
                                $showPanelButton = false;
                                break;
                            }
                        }
                    ?>
                    <div class="d-flex align-items-center gap-3">
                        <?php if ($showPanelButton): ?>
                            <a class="btn btn-primary btn-sm" href="<?= e(url('painel')) ?>">Acessar painel</a>
                        <?php endif; ?>
                        <span class="small text-muted"><?= e(Auth::user()['nome']) ?> - <?= e(Auth::user()['perfil']) ?></span>
                        <form method="post" action="<?= e(url('logout')) ?>">
                            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                            <button class="btn btn-outline-secondary btn-sm" type="submit">Sair</button>
                        </form>
                    </div>
                <?php else: ?>
                    <a class="btn btn-primary btn-sm" href="<?= e(url('login')) ?>">Entrar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <?php if ($message = flash('success')): ?>
        <div class="container mt-3">
            <div class="alert alert-success" data-auto-dismiss><?= e($message) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($message = flash('error')): ?>
        <div class="container mt-3">
            <div class="alert alert-danger" data-auto-dismiss><?= e($message) ?></div>
        </div>
    <?php endif; ?>

    <?= $content ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
