<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?></title>
    <link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body class="pagina-login">
<a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>
<main class="caixa-login" id="conteudo" tabindex="-1">
    <h1>📚 <?= APP_NAME ?></h1>
    <p class="subtitulo">Faça login para acessar o sistema</p>

    <?php if ($mensagem = flash('erro')): $tipo = 'erro'; require APP . '/views/components/alerta.php'; endif; ?>
    <?php if ($mensagem = flash('sucesso')): $tipo = 'success'; require APP . '/views/components/alerta.php'; endif; ?>

    <form method="POST" action="<?= url('auth/autenticar') ?>" data-validar>
        <?= csrf_field() ?>
        <div class="form-feedback" aria-live="polite"></div>
        <?php
        $idCampo = 'email'; $nomeCampo = 'email'; $rotuloCampo = 'E-mail'; $tipoCampo = 'email';
        $valorCampo = $_POST['email'] ?? ''; $obrigatorioCampo = true;
        $atributosCampo = 'placeholder="seu@email.com" autocomplete="email" inputmode="email"';
        require APP . '/views/components/campo.php';

        $idCampo = 'senha'; $nomeCampo = 'senha'; $rotuloCampo = 'Senha'; $tipoCampo = 'password';
        $valorCampo = ''; $obrigatorioCampo = true;
        $atributosCampo = 'placeholder="••••••••" autocomplete="current-password"';
        require APP . '/views/components/campo.php';
        ?>
        <button type="submit" class="btn btn-primary btn-login">Entrar</button>
    </form>
    <p class="form-hint">Esqueceu a senha? Procure o administrador da biblioteca para redefinir seu acesso.</p>
</main>
<script src="<?= url('js/app.js') ?>" defer></script>
</body>
</html>
