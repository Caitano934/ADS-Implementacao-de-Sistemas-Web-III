<section class="card">
    <?php
    $tituloCard = '📖 Acervo de Livros';
    $textoAcaoCard = '+ Novo Livro';
    $hrefAcaoCard = isAdmin() ? url('livro/criar') : null;
    require APP . '/views/components/card-cabecalho.php';
    ?>
    <?php if (empty($livros)): ?>
        <p class="estado-vazio">Nenhum livro cadastrado.
            <?php if (isAdmin()): ?><a href="<?= url('livro/criar') ?>">Cadastrar agora</a><?php endif; ?>
        </p>
    <?php else: ?>
    <div class="tabela-responsiva">
    <table>
        <thead>
            <tr><th scope="col">Capa</th><th scope="col">Título</th><th scope="col">Categoria</th><th scope="col">Disponibilidade</th><th scope="col">Total</th><th scope="col">Ações</th></tr>
        </thead>
        <tbody>
        <?php foreach ($livros as $l): ?>
            <tr>
                <td>
                    <?php if ($l['capa']): ?>
                        <img src="<?= url('uploads/capas/' . e($l['capa'])) ?>" class="capa-thumb" alt="Capa do livro <?= e($l['titulo']) ?>">
                    <?php else: ?>
                        <div class="capa-placeholder" aria-hidden="true">📖</div>
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?= e($l['titulo']) ?></strong>
                    <?php if ($l['isbn']): ?><br><small class="texto-secundario">ISBN: <?= e($l['isbn']) ?></small><?php endif; ?>
                </td>
                <td><?= e($l['categoria_nome'] ?? '—') ?></td>
                <td>
                    <span class="badge <?= $l['qtd_disponivel'] > 0 ? 'badge-success' : 'badge-danger' ?>">
                        <?= $l['qtd_disponivel'] > 0 ? 'Disponível' : 'Indisponível' ?> (<?= (int)$l['qtd_disponivel'] ?>)
                    </span>
                </td>
                <td><?= (int)$l['qtd_total'] ?></td>
                <td class="celula-acoes">
                    <div class="btn-acoes">
                        <a href="<?= url('livro/show/' . $l['id']) ?>" class="btn btn-secondary btn-sm">👁 Ver</a>
                        <?php if (isAdmin()): ?>
                        <a href="<?= url('livro/editar/' . $l['id']) ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <button type="button" onclick="confirmarExclusao('<?= url('livro/deletar/' . $l['id']) ?>', <?= e((string)json_encode($l['titulo'], JSON_HEX_APOS | JSON_HEX_QUOT)) ?>)"
                            class="btn btn-danger btn-sm">🗑 Remover</button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</section>
