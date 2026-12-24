<?php require_once APP . '/views/layout/header.php'; ?>
<main id="conteudo" tabindex="-1"><div class="container">
<?php if ($mensagem = flash('sucesso')): $tipo = 'success'; require APP . '/views/components/alerta.php'; endif; ?>
<?php if ($mensagem = flash('erro')): $tipo = 'erro'; require APP . '/views/components/alerta.php'; endif; ?>
<?php require_once APP . '/views/' . str_replace('.', '/', $content_view) . '.php'; ?>
</div></main>
<?php require_once APP . '/views/layout/footer.php'; ?>
