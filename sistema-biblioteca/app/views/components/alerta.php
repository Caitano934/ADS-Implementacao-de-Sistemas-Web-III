<?php
/** Componente reutilizável: alerta.
 * Uso: $tipo = 'success'|'erro'|'warning'; $mensagem = '...';
 *      require APP . '/views/components/alerta.php';
 */
$classeAlerta = $tipo === 'success' ? 'alert-success' : ($tipo === 'warning' ? 'alert-warning' : 'alert-erro');
?>
<div class="alert <?= $classeAlerta ?>" role="<?= $tipo === 'erro' ? 'alert' : 'status' ?>"><?= e($mensagem) ?></div>
