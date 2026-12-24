<section class="inicio">
    <h1>📚 Bem-vindo ao Sistema de Biblioteca</h1>
    <p>Consulte o acervo e verifique a disponibilidade dos livros.</p>
    <div class="inicio-acoes">
        <?php $textoBotao = '📖 Ver Acervo'; $hrefBotao = url('livro/index'); $tipoBotao = 'primary'; require APP . '/views/components/botao.php'; ?>
        <?php $textoBotao = '✍️ Autores'; $hrefBotao = url('autor/index'); $tipoBotao = 'secondary'; require APP . '/views/components/botao.php'; ?>
        <?php $textoBotao = '🏷️ Categorias'; $hrefBotao = url('categoria/index'); $tipoBotao = 'secondary'; require APP . '/views/components/botao.php'; ?>
    </div>
</section>
