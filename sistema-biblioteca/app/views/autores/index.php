<section class="card">
    <?php $tituloCard = '✍️ Autores'; $textoAcaoCard = '+ Novo Autor'; $hrefAcaoCard = isAdmin() ? url('autor/criar') : null; require APP . '/views/components/card-cabecalho.php'; ?>
    <?php if (empty($autores)): ?>
        <p class="estado-vazio">Nenhum autor cadastrado.</p>
    <?php else: ?>
    <div class="tabela-responsiva"><table>
        <thead><tr><th scope="col">#</th><th scope="col">Nome</th><th scope="col">Nacionalidade</th><?php if (isAdmin()): ?><th scope="col">Ações</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($autores as $a): ?>
            <tr>
                <td class="celula-id"><?= (int)$a['id'] ?></td>
                <td><strong><?= e($a['nome']) ?></strong></td>
                <td><?= e($a['nacionalidade'] ?? '—') ?></td>
                <?php if (isAdmin()): ?>
                <td class="celula-acoes"><div class="btn-acoes">
                    <a href="<?= url('autor/editar/' . $a['id']) ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                    <button type="button" onclick="confirmarExclusao('<?= url('autor/deletar/' . $a['id']) ?>', <?= e((string)json_encode($a['nome'], JSON_HEX_APOS | JSON_HEX_QUOT)) ?>)" class="btn btn-danger btn-sm">🗑 Remover</button>
                </div></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
