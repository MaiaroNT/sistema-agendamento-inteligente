<?php use App\Core\Auth; ?>

<aside class="col-lg-2 sidebar p-3 d-none d-lg-block">
    <nav class="d-grid gap-1">
        <a class="<?= e(active_route('painel')) ?>" href="<?= e(url('painel')) ?>">Painel administrativo</a>
        <a class="<?= e(active_route('pacientes')) ?>" href="<?= e(url('pacientes')) ?>">Pacientes</a>
        <a class="<?= e(active_route('agenda')) ?>" href="<?= e(url('agenda')) ?>">Agenda</a>
        <a class="<?= e(active_route('fila-espera')) ?>" href="<?= e(url('fila-espera')) ?>">Fila de espera</a>
        <?php if ((Auth::user()['perfil'] ?? '') === 'administrador'): ?>
            <?php $logsActive = active_route('relatorios/logs') === 'active'; ?>
            <a class="<?= e(active_route('medicos')) ?>" href="<?= e(url('medicos')) ?>">Médicos</a>
            <a class="<?= e(active_route('especialidades')) ?>" href="<?= e(url('especialidades')) ?>">Especialidades</a>
            <a class="<?= e(active_route('unidades')) ?>" href="<?= e(url('unidades')) ?>">Unidades</a>
            <a class="<?= e(!$logsActive ? active_route('relatorios') : '') ?>" href="<?= e(url('relatorios/consultas')) ?>">Relatórios</a>
            <a class="<?= e(active_route('relatorios/logs')) ?>" href="<?= e(url('relatorios/logs')) ?>">Logs</a>
            <a class="<?= e(active_route('usuarios')) ?>" href="<?= e(url('usuarios')) ?>">Usuários</a>
        <?php endif; ?>
    </nav>
</aside>
