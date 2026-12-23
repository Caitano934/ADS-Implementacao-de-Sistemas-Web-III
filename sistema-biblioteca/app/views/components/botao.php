<?php
/** Componente reutilizável: botão/link de ação.
 * Uso: $textoBotao, $hrefBotao (opcional), $tipoBotao (primary|success|danger|secondary|warning),
 *      $classeBotao (opcional, ex.: 'btn-sm').
 */
$tipoBotao = $tipoBotao ?? 'primary';
$classeBotao = trim('btn btn-' . $tipoBotao . ' ' . ($classeBotao ?? ''));
?>
<?php if (!empty($hrefBotao)): ?>
<a href="<?= e($hrefBotao) ?>" class="<?= e($classeBotao) ?>"><?= e($textoBotao) ?></a>
<?php else: ?>
<button type="<?= e($submitBotao ?? 'submit') ?>" class="<?= e($classeBotao) ?>"><?= e($textoBotao) ?></button>
<?php endif; ?>
<?php $hrefBotao = null; $classeBotao = null; ?>
