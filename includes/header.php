<?php
$navigation = [
    'inicio' => ['Inicio', 'index.php', '⌂'],
    'tiendas' => ['Tiendas', 'views/tiendas/index.php', '▤'],
    'titulos' => ['Títulos', 'views/titulos/index.php', '▥'],
];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Web::escape($pageTitle) ?> · BookManager</title>
    <link rel="stylesheet" href="<?= $root ?>assets/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $root ?>assets/dashboard.css">
</head>
<body>
<a class="visually-hidden-focusable skip-link" href="#contenido">Ir al contenido</a>
<div class="dashboard">
    <aside class="sidebar">
        <a class="brand" href="<?= $root ?>index.php"><span aria-hidden="true" class="brand-mark">B</span> BookManager</a>
        <nav class="nav dashboard-nav" aria-label="Menú principal">
            <?php foreach ($navigation as $key => [$label, $path, $icon]): ?>
                <a class="nav-link<?= $section === $key ? ' active' : '' ?>" href="<?= $root . $path ?>"
                    <?= $section === $key ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true"><?= $icon ?></span><?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">Gestión de librería</div>
    </aside>
    <main class="workspace" id="contenido">
        <div class="main-content">
            <?php if (isset($_SESSION['flash'])): ?>
                <div class="alert alert-success" role="status"><?= Web::escape($_SESSION['flash']) ?></div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>
