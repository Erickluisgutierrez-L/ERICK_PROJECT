<?php
declare(strict_types=1);

final class CrudController
{
    private const MODULES = [
        'tiendas' => [
            'label' => 'Tiendas', 'singular' => 'tienda', 'id' => 'id_tienda', 'name' => 'nombre_tienda',
            'subtitle' => 'Administra los puntos de distribución de tu librería.',
            'fields' => [
                'nombre_tienda' => ['Nombre de la tienda', 'text', 100, true],
                'ciudad' => ['Ciudad', 'text', 80, false],
                'direccion' => ['Dirección', 'text', 160, false],
            ],
            'columns' => ['nombre_tienda' => 'Tienda', 'ciudad' => 'Ciudad', 'direccion' => 'Dirección'],
        ],
        'titulos' => [
            'label' => 'Títulos', 'singular' => 'título', 'id' => 'id_titulo', 'name' => 'titulo',
            'subtitle' => 'Administra el catálogo de libros y sus editoriales.',
            'fields' => [
                'titulo' => ['Título del libro', 'text', 160, true],
                'tipo' => ['Género', 'text', 60, false],
                'id_pub' => ['Editorial', 'select', 0, true],
                'precio' => ['Precio (RD$)', 'price', 12, true],
            ],
            'columns' => ['titulo' => 'Título', 'tipo' => 'Género', 'nombre_pub' => 'Editorial', 'precio' => 'Precio'],
        ],
    ];

    public function __construct(private PDO $db)
    {
    }

    public function run(string $section, string $action): void
    {
        $root = '../../';
        $module = self::MODULES[$section];
        $model = $section === 'tiendas' ? new Tienda($this->db) : new Titulo($this->db);
        $pageTitle = match ($action) {
            'crear' => 'Crear ' . $module['singular'],
            'editar' => 'Editar ' . $module['singular'],
            'eliminar' => 'Eliminar ' . $module['singular'],
            default => $module['label'],
        };

        $isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
        if ($isPost) {
            Web::verifyCsrf();
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $record = [];
        if ($action === 'editar' || $action === 'eliminar') {
            $record = $id ? $model->getById($id) : null;
            if ($record === null) {
                http_response_code(404);
                require __DIR__ . '/../views/_missing.php';
                return;
            }
        }

        $error = null;
        if ($isPost) {
            try {
                switch ($action) {
                    case 'crear':
                        $model->create($_POST);
                        Web::redirect('index.php', 'Registro creado correctamente.');
                        break;
                    case 'editar':
                        $model->update($id, $_POST);
                        Web::redirect('index.php', 'Cambios guardados correctamente.');
                        break;
                    case 'eliminar':
                        $removed = $model->delete($id);
                        Web::redirect('index.php', $removed ? 'Registro eliminado correctamente.' : 'El registro ya había sido eliminado.');
                        break;
                }
            } catch (DomainException $exception) {
                http_response_code(422);
                $error = $exception->getMessage();
            } catch (PDOException $exception) {
                if (($exception->errorInfo[0] ?? null) !== '23000') {
                    throw $exception;
                }
                http_response_code(409);
                $error = 'La base de datos rechazó el cambio por una relación o un dato duplicado.';
            }
        }

        $form = in_array($action, ['crear', 'editar'], true);
        $values = $isPost ? $_POST : $record;
        $editoriales = $form && $model instanceof Titulo ? $model->getEditoriales() : [];
        $rows = $action === 'index' ? $model->getAll() : [];

        require __DIR__ . '/../includes/header.php';

        if ($error !== null) {
            echo '<div class="alert alert-danger" role="alert">' . Web::escape($error) . '</div>';
        }

        $template = match ($action) {
            'index' => '_list.php',
            'eliminar' => '_delete.php',
            default => '_form.php',
        };

        require __DIR__ . '/../views/' . $template;
        require __DIR__ . '/../includes/footer.php';
    }
}
