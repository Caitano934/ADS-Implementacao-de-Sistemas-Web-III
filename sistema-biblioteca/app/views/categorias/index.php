<section class="card">
    <?php $tituloCard = '🏷️ Categorias'; $textoAcaoCard = '+ Nova Categoria'; $hrefAcaoCard = isAdmin() ? url('categoria/criar') : null; require APP . '/views/components/card-cabecalho.php'; ?>
    <?php if (empty($categorias)): ?>
        <p class="estado-vazio">Nenhuma categoria cadastrada.</p>
    <?php else: ?>
    <div class="tabela-responsiva"><table>
        <thead><tr><th scope="col">#</th><th scope="col">Nome</th><th scope="col">Descrição</th><?php if (isAdmin()): ?><th scope="col">Ações</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($categorias as $c): ?>
            <tr>
                <td class="celula-id"><?= (int)$c['id'] ?></td>
                <td><strong><?= e($c['nome']) ?></strong></td>
                <td><?= e($c['descricao'] ?? '—') ?></td>
                <?php if (isAdmin()): ?>
                <td class="celula-acoes"><div class="btn-acoes">
                    <a href="<?= url('categoria/editar/' . $c['id']) ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                    <button type="button" onclick="confirmarExclusao('<?= url('categoria/deletar/' . $c['id']) ?>', <?= e((string)json_encode($c['nome'], JSON_HEX_APOS | JSON_HEX_QUOT)) ?>)" class="btn btn-danger btn-sm">🗑 Remover</button>
                </div></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
