<section class="card card--medio">
    <?php $tituloCard = $titulo; $hrefVoltar = url('livro/index'); require APP . '/views/components/card-cabecalho.php'; ?>

    <?php if (!empty($erros)): ?>
    <ul class="erros-lista" role="alert">
        <?php foreach ($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <form method="POST" action="<?= url($livro && isset($livro['id']) ? 'livro/atualizar' : 'livro/salvar') ?>" enctype="multipart/form-data" data-validar>
        <?= csrf_field() ?>
        <div class="form-feedback" aria-live="polite"></div>
        <?php if ($livro && isset($livro['id'])): ?>
            <input type="hidden" name="id" value="<?= (int)$livro['id'] ?>">
        <?php endif; ?>

        <div class="form-row">
            <?php
            $idCampo = 'titulo'; $nomeCampo = 'titulo'; $rotuloCampo = 'Título'; $tipoCampo = 'text';
            $valorCampo = $livro['titulo'] ?? ''; $obrigatorioCampo = true;
            $atributosCampo = 'maxlength="200"'; $ajudaCampo = 'Máx. 200 caracteres';
            require APP . '/views/components/campo.php';

            $idCampo = 'isbn'; $nomeCampo = 'isbn'; $rotuloCampo = 'ISBN'; $tipoCampo = 'text';
            $valorCampo = $livro['isbn'] ?? ''; $obrigatorioCampo = false;
            $atributosCampo = 'maxlength="20" inputmode="text"'; $ajudaCampo = 'Ex.: 978-85-359-0277-5';
            require APP . '/views/components/campo.php';
            ?>
        </div>
        <div class="form-row">
            <?php
            $idCampo = 'ano'; $nomeCampo = 'ano'; $rotuloCampo = 'Ano de publicação'; $tipoCampo = 'number';
            $valorCampo = $livro['ano'] ?? ''; $obrigatorioCampo = false;
            $atributosCampo = 'min="1000" max="2099" inputmode="numeric"';
            require APP . '/views/components/campo.php';

            $idCampo = 'qtd_total'; $nomeCampo = 'qtd_total'; $rotuloCampo = 'Quantidade total'; $tipoCampo = 'number';
            $valorCampo = $livro['qtd_total'] ?? '1'; $obrigatorioCampo = true;
            $atributosCampo = 'min="1" inputmode="numeric"';
            require APP . '/views/components/campo.php';
            ?>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="id_categoria">Categoria</label>
                <select id="id_categoria" name="id_categoria" class="form-control">
                    <option value="">— Selecione —</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= ($livro['id_categoria'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                            <?= e($c['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="campo-erro" id="erro-id_categoria" role="alert"></span>
            </div>
            <fieldset class="form-group" style="border:0;">
                <legend style="font-size:.92rem;font-weight:600;color:#374151;margin-bottom:.3rem;">Autores</legend>
                <?php $autoresSelecionados = array_column($livro['autores'] ?? [], 'id'); ?>
                <div class="checkbox-lista">
                    <?php foreach ($autores as $a): ?>
                    <label>
                        <input type="checkbox" name="autores[]" value="<?= (int)$a['id'] ?>" <?= in_array($a['id'], $autoresSelecionados) ? 'checked' : '' ?>>
                        <?= e($a['nome']) ?>
                    </label>
                    <?php endforeach; ?>
                    <?php if (empty($autores)): ?><span class="texto-secundario">Nenhum autor cadastrado.</span><?php endif; ?>
                </div>
                <span class="form-hint">Marque um ou mais autores.</span>
            </fieldset>
        </div>
        <div class="form-group">
            <label for="sinopse">Sinopse</label>
            <textarea id="sinopse" name="sinopse" class="form-control" rows="3"><?= e($livro['sinopse'] ?? '') ?></textarea>
            <span class="campo-erro" id="erro-sinopse" role="alert"></span>
        </div>
        <div class="form-group">
            <label for="capa">Imagem da capa</label>
            <input type="file" id="capa" name="capa" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" data-tamanho-maximo="2097152" aria-describedby="ajuda-capa erro-capa">
            <span class="form-hint" id="ajuda-capa">JPG, PNG, GIF ou WebP — máx. 2 MB</span>
            <span class="campo-erro" id="erro-capa" role="alert"></span>
            <?php if (!empty($livro['capa'])): ?>
                <div style="margin-top:.5rem;display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
                    <img src="<?= url('uploads/capas/' . e($livro['capa'])) ?>" style="height:80px;border-radius:4px;" alt="Capa atual do livro <?= e($livro['titulo'] ?? '') ?>">
                    <small class="texto-secundario">Capa atual — envie uma nova para substituir</small>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-acoes">
            <?php $textoBotao = '💾 Salvar'; $hrefBotao = null; $tipoBotao = 'success'; require APP . '/views/components/botao.php'; ?>
            <?php $textoBotao = 'Cancelar'; $hrefBotao = url('livro/index'); $tipoBotao = 'secondary'; require APP . '/views/components/botao.php'; ?>
        </div>
    </form>
</section>
