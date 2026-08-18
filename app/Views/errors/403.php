<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acesso negado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="card">
            <div class="card-body">
                <h1 class="h3">Acesso negado</h1>
                <p class="text-muted">Seu perfil nao possui permissao para acessar esta area.</p>
                <a class="btn btn-primary" href="<?= e(url('painel')) ?>">Voltar ao painel</a>
            </div>
        </div>
    </main>
</body>
</html>
