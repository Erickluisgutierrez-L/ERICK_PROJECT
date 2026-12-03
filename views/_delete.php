<a class="back-link" href="index.php">← Volver a <?= Web::escape($module['label']) ?></a>
<div class="page-heading"><div><h1><?= Web::escape($pageTitle) ?></h1><p>Confirma la eliminación del registro.</p></div></div>
<form method="post" class="card surface form-surface">
    <input type="hidden" name="csrf" value="<?= Web::csrf() ?>">
    <p class="mb-2">¿Quieres eliminar «<strong><?= Web::escape($record[$module['name']]) ?></strong>»?</p>
    <p class="text-secondary mb-0">La eliminación es permanente.</p>
    <div class="form-actions">
        <button class="btn btn-danger" type="submit">Eliminar registro</button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </div>
</form>
