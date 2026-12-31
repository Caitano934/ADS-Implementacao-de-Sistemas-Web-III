<section class="card card--estreito">
    <?php $tituloCard = $titulo; $hrefVoltar = url('autor/index'); require APP . '/views/components/card-cabecalho.php'; ?>
    <?php if (!empty($erros)): ?>
        <ul class="erros-lista" role="alert"><?php foreach ($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <form method="POST" action="<?= url($autor && isset($autor['id']) ? 'autor/atualizar' : 'autor/salvar') ?>" data-validar>
        <?= csrf_field() ?>
        <div class="form-feedback" aria-live="polite"></div>
        <?php if ($autor && isset($autor['id'])): ?><input type="hidden" name="id" value="<?= (int)$autor['id'] ?>"><?php endif; ?>
        <?php
        $idCampo = 'nome'; $nomeCampo = 'nome'; $rotuloCampo = 'Nome'; $tipoCampo = 'text';
        $valorCampo = $autor['nome'] ?? ''; $obrigatorioCampo = true; $atributosCampo = 'maxlength="150" autocomplete="name"';
        require APP . '/views/components/campo.php';
        $idCampo = 'nacionalidade'; $nomeCampo = 'nacionalidade'; $rotuloCampo = 'Nacionalidade'; $tipoCampo = 'text';
        $valorCampo = $autor['nacionalidade'] ?? ''; $obrigatorioCampo = false; $atributosCampo = 'maxlength="100"';
        require APP . '/views/components/campo.php';
        ?>
        <div class="form-acoes">
            <?php $textoBotao = '💾 Salvar'; $hrefBotao = null; $tipoBotao = 'success'; require APP . '/views/components/botao.php'; ?>
            <?php $textoBotao = 'Cancelar'; $hrefBotao = url('autor/index'); $tipoBotao = 'secondary'; require APP . '/views/components/botao.php'; ?>
        </div>
    </form>
</section>
