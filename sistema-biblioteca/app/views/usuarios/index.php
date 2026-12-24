<section class="card">
    <?php $tituloCard = '👥 Gerenciar Usuários'; $textoAcaoCard = '+ Novo Usuário'; $hrefAcaoCard = url('usuario/criar'); require APP . '/views/components/card-cabecalho.php'; ?>
    <?php if (empty($usuarios)): ?>
        <p class="estado-vazio">Nenhum usuário cadastrado.</p>
    <?php else: ?>
    <div class="tabela-responsiva"><table>
        <thead><tr><th scope="col">#</th><th scope="col">Nome</th><th scope="col">E-mail</th><th scope="col">Perfil</th><th scope="col">Status</th><th scope="col">Ações</th></tr></thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td class="celula-id"><?= (int)$u['id'] ?></td>
                <td><strong><?= e($u['nome']) ?></strong></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge <?= $u['perfil'] === 'admin' ? 'badge-warning' : 'badge-success' ?>"><?= e($u['perfil']) ?></span></td>
                <td><span class="badge <?= $u['ativo'] ? 'badge-success' : 'badge-danger' ?>"><?= $u['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                <td class="celula-acoes"><div class="btn-acoes">
                    <a href="<?= url('usuario/editar/' . $u['id']) ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                    <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                    <button type="button" onclick="confirmarExclusao('<?= url('usuario/deletar/' . $u['id']) ?>', <?= e((string)json_encode($u['nome'], JSON_HEX_APOS | JSON_HEX_QUOT)) ?>)" class="btn btn-danger btn-sm">🗑 Remover</button>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
