<section class="card card--estreito">
    <?php $tituloCard = '👤 Meu Perfil'; require APP . '/views/components/card-cabecalho.php'; ?>

    <div class="tabela-responsiva"><table style="margin-bottom:1.5rem;">
        <tr><th scope="row" class="rotulo-detalhe">Nome</th><td><?= e($usuario['nome']) ?></td></tr>
        <tr><th scope="row" class="rotulo-detalhe">E-mail</th><td><?= e($usuario['email']) ?></td></tr>
        <tr><th scope="row" class="rotulo-detalhe">Perfil</th>
            <td><span class="badge <?= $usuario['perfil'] === 'admin' ? 'badge-warning' : 'badge-success' ?>"><?= e($usuario['perfil']) ?></span></td></tr>
        <tr><th scope="row" class="rotulo-detalhe">Membro desde</th><td><?= date('d/m/Y', strtotime($usuario['criado_em'])) ?></td></tr>
    </table></div>

    <hr style="border-color:#e5e7eb;margin-bottom:1.2rem;">
    <h2 style="font-size:1.05rem;color:#1a3a5c;margin-bottom:1rem;">🔒 Alterar senha</h2>

    <form method="POST" action="<?= url('usuario/alterarSenha') ?>" data-validar>
        <?= csrf_field() ?>
        <div class="form-feedback" aria-live="polite"></div>
        <?php
        $idCampo = 'senha_atual'; $nomeCampo = 'senha_atual'; $rotuloCampo = 'Senha atual'; $tipoCampo = 'password';
        $valorCampo = ''; $obrigatorioCampo = true; $atributosCampo = 'autocomplete="current-password"';
        require APP . '/views/components/campo.php';
        ?>
        <div class="form-row">
            <?php
            $idCampo = 'nova_senha'; $nomeCampo = 'nova_senha'; $rotuloCampo = 'Nova senha'; $tipoCampo = 'password';
            $valorCampo = ''; $obrigatorioCampo = true; $atributosCampo = 'minlength="6" autocomplete="new-password"'; $ajudaCampo = 'Mínimo de 6 caracteres';
            require APP . '/views/components/campo.php';

            $idCampo = 'confirmar_nova_senha'; $nomeCampo = 'confirmar_nova_senha'; $rotuloCampo = 'Confirmar nova senha'; $tipoCampo = 'password';
            $valorCampo = ''; $obrigatorioCampo = true; $atributosCampo = 'autocomplete="new-password" data-confirmar="nova_senha"';
            require APP . '/views/components/campo.php';
            ?>
        </div>
        <?php $textoBotao = '🔒 Alterar senha'; $hrefBotao = null; $tipoBotao = 'success'; require APP . '/views/components/botao.php'; ?>
    </form>
</section>
