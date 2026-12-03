<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../controllers/CrudController.php';

(new CrudController((new Database())->connect()))->run('titulos', 'eliminar');
