<div class="page-heading">
    <div>
        <h1><?= Web::escape($pageTitle) ?></h1>
        <p><?= Web::escape($module['subtitle']) ?></p>
    </div>
    <a class="btn btn-primary" href="crear.php">+ <?= $section === 'tiendas' ? 'Nueva tienda' : 'Nuevo título' ?></a>
</div>
<section class="card surface" aria-label="Listado de <?= Web::escape($module['label']) ?>">
    <div class="section-heading">
        <h2>Listado de <?= $section === 'tiendas' ? 'tiendas' : 'títulos' ?></h2>
        <span class="record-count"><?= count($rows) ?> <?= count($rows) === 1 ? 'registro' : 'registros' ?></span>
    </div>
    <?php if ($rows === []): ?>
        <p class="empty-state">Todavía no hay registros. Usa el botón superior para crear el primero.</p>
    <?php else: ?>
        <div class="table-responsive" tabindex="0" role="region" aria-label="Tabla de registros">
            <table class="table align-middle data-table mb-0">
                <thead><tr>
                    <?php foreach ($module['columns'] as $label): ?>
                        <th scope="col"><?= Web::escape($label) ?></th>
                    <?php endforeach; ?>
                    <th scope="col" class="text-end">Acciones</th>
                </tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($module['columns'] as $key => $label): ?>
                            <?php if ($key === $module['name']): ?>
                                <th scope="row"><?= Web::escape($row[$key]) ?><small class="row-id">#<?= (int) $row[$module['id']] ?></small></th>
                            <?php else: ?>
                                <td><?= Web::escape($key === 'precio' ? 'RD$ ' . number_format((float) $row[$key], 2, '.', ',') : ($row[$key] ?? '—')) ?></td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="editar.php?id=<?= (int) $row[$module['id']] ?>" aria-label="Editar <?= Web::escape($row[$module['name']]) ?>">Editar</a>
                            <a class="btn btn-sm btn-outline-danger" href="eliminar.php?id=<?= (int) $row[$module['id']] ?>" aria-label="Eliminar <?= Web::escape($row[$module['name']]) ?>">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
