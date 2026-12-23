<?php
/** Componente reutilizável: cabeçalho de card.
 * Uso: $tituloCard, $hrefVoltar (opcional), $textoAcaoCard/$hrefAcaoCard (opcionais).
 */
?>
<div class="card-header">
    <h1 class="card-titulo"><?= e($tituloCard) ?></h1>
    <?php if (!empty($hrefAcaoCard)): ?>
        <a href="<?= e($hrefAcaoCard) ?>" class="btn btn-primary"><?= e($textoAcaoCard) ?></a>
    <?php elseif (!empty($hrefVoltar)): ?>
        <a href="<?= e($hrefVoltar) ?>" class="btn btn-secondary btn-sm">← Voltar</a>
    <?php endif; ?>
</div>
<?php $hrefVoltar = null; $hrefAcaoCard = null; $textoAcaoCard = null; ?>
