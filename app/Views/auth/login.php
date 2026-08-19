<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="text-center mb-4">
            <a class="navbar-brand text-primary fs-3" href="<?= e(url('/')) ?>">FilaClin</a>
            <p class="text-muted mt-2 mb-0">Entre para gerenciar agenda, pacientes e fila de espera.</p>
        </div>

        <?php if ($message = flash('error')): ?>
            <div class="alert alert-danger"><?= e($message) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="post" action="<?= e(url('login')) ?>">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

                    <div class="mb-3">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control" id="email" type="email" name="email" value="<?= e(old('email')) ?>" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="senha">Senha</label>
                        <input class="form-control" id="senha" type="password" name="senha" required>
                    </div>

                    <button class="btn btn-primary w-100" type="submit">Entrar</button>
                </form>
            </div>
        </div>

        <p class="small text-muted text-center mt-3">
            Acesso inicial: admin@filaclin.test / 123456
        </p>
    </div>
</div>
