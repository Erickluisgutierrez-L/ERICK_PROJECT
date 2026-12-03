<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$db = (new Database())->connect();
$tiendas = new Tienda($db);
$titulos = new Titulo($db);
$section = 'inicio';
$pageTitle = 'Inicio';
$root = './';

require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><h1>Inicio</h1><p>Consulta el estado del catálogo y de la red de distribución.</p></div></div>
<div class="row g-3 metric-grid">
    <div class="col-md-4"><section class="card surface metric"><h2>Tiendas registradas</h2><strong><?= $tiendas->count() ?></strong><a href="views/tiendas/index.php">Ver tiendas →</a></section></div>
    <div class="col-md-4"><section class="card surface metric"><h2>Títulos en catálogo</h2><strong><?= $titulos->count() ?></strong><a href="views/titulos/index.php">Ver títulos →</a></section></div>
    <div class="col-md-4"><section class="card surface metric"><h2>Editoriales disponibles</h2><strong><?= $titulos->countEditoriales() ?></strong><span>Asociadas al catálogo</span></section></div>
</div>
<section class="card surface quick-actions">
    <h2>Acciones rápidas</h2>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="views/titulos/crear.php">+ Nuevo título</a>
        <a class="btn btn-outline-secondary" href="views/tiendas/crear.php">+ Nueva tienda</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
