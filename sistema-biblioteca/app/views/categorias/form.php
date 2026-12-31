<section class="card card--estreito">
    <?php $tituloCard = $titulo; $hrefVoltar = url('categoria/index'); require APP . '/views/components/card-cabecalho.php'; ?>
    <?php if (!empty($erros)): ?>
        <ul class="erros-lista" role="alert"><?php foreach ($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <form method="POST" action="<?= url($categoria && isset($categoria['id']) ? 'categoria/atualizar' : 'categoria/salvar') ?>" data-validar>
        <?= csrf_field() ?>
        <div class="form-feedback" aria-live="polite"></div>
        <?php if ($categoria && isset($categoria['id'])): ?><input type="hidden" name="id" value="<?= (int)$categoria['id'] ?>"><?php endif; ?>
        <?php
        $idCampo = 'nome'; $nomeCampo = 'nome'; $rotuloCampo = 'Nome'; $tipoCampo = 'text';
        $valorCampo = $categoria['nome'] ?? ''; $obrigatorioCampo = true; $atributosCampo = 'maxlength="100"';
        require APP . '/views/components/campo.php';
        ?>
        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" class="form-control" rows="3"><?= e($categoria['descricao'] ?? '') ?></textarea>
            <span class="campo-erro" id="erro-descricao" role="alert"></span>
        </div>
        <div class="form-acoes">
            <?php $textoBotao = '💾 Salvar'; $hrefBotao = null; $tipoBotao = 'success'; require APP . '/views/components/botao.php'; ?>
            <?php $textoBotao = 'Cancelar'; $hrefBotao = url('categoria/index'); $tipoBotao = 'secondary'; require APP . '/views/components/botao.php'; ?>
        </div>
    </form>
</section>
