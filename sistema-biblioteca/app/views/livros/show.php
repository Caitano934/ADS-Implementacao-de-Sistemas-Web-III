<section class="card card--medio">
    <div class="card-header">
        <h1 class="card-titulo">📖 <?= e($livro['titulo']) ?></h1>
        <div class="btn-acoes">
            <?php if (isAdmin()): ?>
            <a href="<?= url('livro/editar/' . $livro['id']) ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
            <button type="button" onclick="confirmarExclusao('<?= url('livro/deletar/' . $livro['id']) ?>', <?= e((string)json_encode($livro['titulo'], JSON_HEX_APOS | JSON_HEX_QUOT)) ?>)" class="btn btn-danger btn-sm">🗑 Remover</button>
            <?php endif; ?>
            <a href="<?= url('livro/index') ?>" class="btn btn-secondary btn-sm">← Voltar</a>
        </div>
    </div>
    <div class="detalhes-livro">
        <div>
            <?php if ($livro['capa']): ?>
                <img src="<?= url('uploads/capas/' . e($livro['capa'])) ?>" class="capa-detalhe" alt="Capa do livro <?= e($livro['titulo']) ?>">
            <?php else: ?>
                <div class="capa-placeholder-grande" aria-hidden="true">📖</div>
            <?php endif; ?>
        </div>
        <div class="detalhes-livro-info">
            <div class="tabela-responsiva"><table>
                <tr><th scope="row" class="rotulo-detalhe">ISBN</th><td><?= e($livro['isbn'] ?? '—') ?></td></tr>
                <tr><th scope="row" class="rotulo-detalhe">Ano</th><td><?= e((string)($livro['ano'] ?? '—')) ?></td></tr>
                <tr><th scope="row" class="rotulo-detalhe">Categoria</th><td><?= e($livro['categoria_nome'] ?? '—') ?></td></tr>
                <tr><th scope="row" class="rotulo-detalhe">Autores</th>
                    <td><?= !empty($livro['autores']) ? e(implode(', ', array_column($livro['autores'], 'nome'))) : '—' ?></td></tr>
                <tr><th scope="row" class="rotulo-detalhe">Disponibilidade</th>
                    <td><span class="badge <?= $livro['qtd_disponivel'] > 0 ? 'badge-success' : 'badge-danger' ?>">
                        <?= $livro['qtd_disponivel'] > 0 ? 'Disponível' : 'Indisponível' ?> — <?= (int)$livro['qtd_disponivel'] ?> de <?= (int)$livro['qtd_total'] ?> exemplares</span></td></tr>
            </table></div>
            <?php if ($livro['sinopse']): ?>
                <div style="margin-top:1rem;">
                    <strong>Sinopse</strong>
                    <p class="texto-secundario" style="margin-top:.4rem;line-height:1.6;"><?= nl2br(e($livro['sinopse'])) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
