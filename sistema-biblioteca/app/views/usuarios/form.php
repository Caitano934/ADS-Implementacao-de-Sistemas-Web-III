<section class="card card--estreito">
    <?php $tituloCard = $titulo; $hrefVoltar = url('usuario/index'); require APP . '/views/components/card-cabecalho.php'; ?>

    <?php if (!empty($erros)): ?>
        <ul class="erros-lista" role="alert">
            <?php foreach ($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php $editando = $usuario && isset($usuario['id']); ?>
    <form method="POST" action="<?= url($editando ? 'usuario/atualizar' : 'usuario/salvar') ?>" data-validar>
        <?= csrf_field() ?>
        <div class="form-feedback" aria-live="polite"></div>
        <?php if ($editando): ?>
            <input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">
        <?php endif; ?>

        <?php
        $idCampo = 'nome'; $nomeCampo = 'nome'; $rotuloCampo = 'Nome'; $tipoCampo = 'text';
        $valorCampo = $usuario['nome'] ?? ''; $obrigatorioCampo = true; $atributosCampo = 'maxlength="150" autocomplete="name"';
        require APP . '/views/components/campo.php';

        $idCampo = 'email'; $nomeCampo = 'email'; $rotuloCampo = 'E-mail'; $tipoCampo = 'email';
        $valorCampo = $usuario['email'] ?? ''; $obrigatorioCampo = true; $atributosCampo = 'maxlength="150" autocomplete="email" inputmode="email"';
        require APP . '/views/components/campo.php';
        ?>
        <div class="form-group">
            <label for="perfil">Perfil <span class="obrigatorio" aria-hidden="true">*</span></label>
            <select id="perfil" name="perfil" class="form-control" required>
                <option value="leitor" <?= ($usuario['perfil'] ?? 'leitor') === 'leitor' ? 'selected' : '' ?>>Leitor</option>
                <option value="admin" <?= ($usuario['perfil'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
            <span class="campo-erro" id="erro-perfil" role="alert"></span>
        </div>

        <?php if (!$editando): ?>
        <div class="form-row">
            <?php
            $idCampo = 'senha'; $nomeCampo = 'senha'; $rotuloCampo = 'Senha'; $tipoCampo = 'password';
            $valorCampo = ''; $obrigatorioCampo = true; $atributosCampo = 'minlength="6" autocomplete="new-password"'; $ajudaCampo = 'Mínimo de 6 caracteres';
            require APP . '/views/components/campo.php';

            $idCampo = 'confirmar_senha'; $nomeCampo = 'confirmar_senha'; $rotuloCampo = 'Confirmar senha'; $tipoCampo = 'password';
            $valorCampo = ''; $obrigatorioCampo = true; $atributosCampo = 'autocomplete="new-password" data-confirmar="senha"';
            require APP . '/views/components/campo.php';
            ?>
        </div>
        <?php else: ?>
        <hr style="margin:1rem 0;border-color:#e5e7eb">
        <p class="texto-secundario" style="margin-bottom:.75rem;">Deixe em branco para manter a senha atual:</p>
        <div class="form-row">
            <?php
            $idCampo = 'nova_senha'; $nomeCampo = 'nova_senha'; $rotuloCampo = 'Nova senha'; $tipoCampo = 'password';
            $valorCampo = ''; $obrigatorioCampo = false; $atributosCampo = 'minlength="6" autocomplete="new-password"'; $ajudaCampo = 'Mínimo de 6 caracteres';
            require APP . '/views/components/campo.php';

            $idCampo = 'confirmar_nova_senha'; $nomeCampo = 'confirmar_nova_senha'; $rotuloCampo = 'Confirmar nova senha'; $tipoCampo = 'password';
            $valorCampo = ''; $obrigatorioCampo = false; $atributosCampo = 'autocomplete="new-password" data-confirmar="nova_senha"';
            require APP . '/views/components/campo.php';
            ?>
        </div>
        <?php endif; ?>

        <div class="form-acoes">
            <?php $textoBotao = '💾 Salvar'; $hrefBotao = null; $tipoBotao = 'success'; require APP . '/views/components/botao.php'; ?>
            <?php $textoBotao = 'Cancelar'; $hrefBotao = url('usuario/index'); $tipoBotao = 'secondary'; require APP . '/views/components/botao.php'; ?>
        </div>
    </form>
</section>
