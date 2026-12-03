<a class="back-link" href="index.php">← Volver a <?= Web::escape($module['label']) ?></a>
<div class="page-heading"><div><h1><?= Web::escape($pageTitle) ?></h1><p>Los campos con asterisco son obligatorios.</p></div></div>
<form method="post" class="card surface form-surface">
    <input type="hidden" name="csrf" value="<?= Web::csrf() ?>">
    <div class="row g-4">
    <?php foreach ($module['fields'] as $field => [$label, $type, $length, $required]): ?>
        <?php $value = is_scalar($values[$field] ?? null) ? (string) $values[$field] : ''; ?>
        <div class="<?= in_array($field, ['direccion', $module['name']], true) ? 'col-12' : 'col-md-6' ?>">
            <label class="form-label" for="<?= $field ?>"><?= Web::escape($label) ?><?= $required ? ' *' : '' ?></label>
            <?php if ($type === 'select'): ?>
                <select class="form-select" name="<?= $field ?>" id="<?= $field ?>" required>
                    <option value=""><?= $editoriales === [] ? 'No hay editoriales registradas' : 'Selecciona una editorial' ?></option>
                    <?php foreach ($editoriales as $editorial): ?>
                        <option value="<?= (int) $editorial['id_pub'] ?>"<?= (string) $editorial['id_pub'] === $value ? ' selected' : '' ?>><?= Web::escape($editorial['nombre_pub']) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php else: ?>
                <input class="form-control" type="text" name="<?= $field ?>" id="<?= $field ?>" maxlength="<?= $length ?>"
                       value="<?= Web::escape($value) ?>" <?= $required ? 'required' : '' ?>
                       <?= $type === 'price' ? 'inputmode="decimal" pattern="[0-9]{1,8}([.,][0-9]{1,2})?" aria-describedby="precio-ayuda"' : '' ?>>
                <?php if ($type === 'price'): ?><div class="form-text" id="precio-ayuda">Ingresa un monto positivo o cero con hasta dos decimales.</div><?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    </div>
    <div class="form-actions">
        <button class="btn btn-primary" type="submit"><?= $action === 'crear' ? 'Crear registro' : 'Guardar cambios' ?></button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </div>
</form>
