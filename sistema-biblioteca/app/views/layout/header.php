<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body>
<a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>
<?php $rotaAtual = strtolower(explode('/', trim($_GET['url'] ?? 'home', '/'))[0] ?? 'home'); ?>
<header>
<nav class="navbar" aria-label="Navegação principal">
    <a class="navbar-brand" href="<?= url('home/index') ?>">📚 <?= APP_NAME ?></a>
    <?php if (isLoggedIn()): ?>
    <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="menu-principal">☰ Menu</button>
    <div class="navbar-menu" id="menu-principal">
        <ul class="navbar-nav">
            <li><a href="<?= url('home/index') ?>" <?= $rotaAtual === 'home' ? 'aria-current="page"' : '' ?>>Início</a></li>
            <li><a href="<?= url('livro/index') ?>" <?= $rotaAtual === 'livro' ? 'aria-current="page"' : '' ?>>Acervo</a></li>
            <li><a href="<?= url('autor/index') ?>" <?= $rotaAtual === 'autor' ? 'aria-current="page"' : '' ?>>Autores</a></li>
            <li><a href="<?= url('categoria/index') ?>" <?= $rotaAtual === 'categoria' ? 'aria-current="page"' : '' ?>>Categorias</a></li>
            <?php if (isAdmin()): ?><li><a href="<?= url('usuario/index') ?>" <?= $rotaAtual === 'usuario' ? 'aria-current="page"' : '' ?>>Usuários</a></li><?php endif; ?>
        </ul>
        <div class="navbar-user">
            <a href="<?= url('usuario/perfil') ?>">👤 <?= e($_SESSION['usuario_nome'] ?? '') ?></a>
            <?php if (isAdmin()): ?><span class="badge-admin">admin</span><?php endif; ?>
            <a class="sair" href="<?= url('auth/logout') ?>">Sair</a>
        </div>
    </div>
    <?php endif; ?>
</nav>
</header>

<!-- Modal reutilizável de confirmação de exclusão -->
<div class="modal-bg" id="modalExcluir">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitulo" aria-describedby="modalMensagem">
        <h2 id="modalTitulo">⚠️ Confirmar exclusão</h2>
        <p id="modalMensagem">Tem certeza que deseja remover este item? Esta ação não pode ser desfeita.</p>
        <div class="modal-btns">
            <form id="formExcluir" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger">Sim, remover</button>
            </form>
            <button type="button" id="btnCancelarExclusao" onclick="fecharModal()" class="btn btn-secondary">Cancelar</button>
        </div>
    </div>
</div>
