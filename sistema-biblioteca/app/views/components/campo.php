<?php
/** Componente reutilizável: campo de formulário com rótulo associado.
 * Uso: $idCampo, $nomeCampo, $rotuloCampo, $tipoCampo, $valorCampo,
 *      $obrigatorioCampo, $atributosCampo (HTML extra já montado pela view),
 *      $ajudaCampo (opcional).
 */
$tipoCampo = $tipoCampo ?? 'text';
$obrigatorioCampo = !empty($obrigatorioCampo);
?>
<div class="form-group">
    <label for="<?= e($idCampo) ?>"><?= e($rotuloCampo) ?><?php if ($obrigatorioCampo): ?> <span class="obrigatorio" aria-hidden="true">*</span><?php endif; ?></label>
    <input type="<?= e($tipoCampo) ?>" id="<?= e($idCampo) ?>" name="<?= e($nomeCampo) ?>"
           class="form-control" value="<?= e((string)($valorCampo ?? '')) ?>"
           <?= $obrigatorioCampo ? 'required' : '' ?> <?= $atributosCampo ?? '' ?>>
    <?php if (!empty($ajudaCampo)): ?><span class="form-hint" id="ajuda-<?= e($idCampo) ?>"><?= e($ajudaCampo) ?></span><?php endif; ?>
    <span class="campo-erro" id="erro-<?= e($idCampo) ?>" role="alert"></span>
</div>
<?php $ajudaCampo = null; $atributosCampo = null; $valorCampo = ''; $obrigatorioCampo = false; ?>
