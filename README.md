# BookManager

Proyecto de Erick Gutierrez para el ITLA. Gestiona tiendas y títulos con PHP 8, PDO, MySQL y una plantilla reutilizable basada en Bootstrap 5.3.8.

## Ejecutar en Laragon

1. Extrae `bookmanager` en `C:\laragon\www\`. Pulsa **Start All** y abre phpMyAdmin o el cliente MySQL de Laragon.
2. Crea una base vacía llamada `dblibreria` con codificación `utf8mb4`. Selecciónala e importa `database/dblibreria.sql`. Incluye datos de ejemplo y una llave foránea de `titulos.id_pub` a `publicadores.id_pub`.
3. Abre `http://localhost/bookmanager/`. La configuración local predeterminada usa `127.0.0.1:3306`, usuario `root` y contraseña vacía. Si tu instalación usa otros datos, copia `config/database.example.php` a `config/database.local.php` y ajústalos. PHP requiere `pdo_mysql` y `mbstring`.

El archivo SQL incluido es un esquema de demostración. Si el docente entrega otro, comprueba los tipos de clave, las columnas y los campos obligatorios antes de importarlo o adaptar los modelos.

## Arquitectura

- `config/database.php` abre una conexión PDO con manejo de excepciones, codificación UTF-8 y preparación nativa.
- `models/` concentra las consultas y validaciones. `Modelo` encapsula PDO y ejecuta todas las consultas con `prepare()` y `execute()`. `Tienda` y `Titulo` definen sus operaciones CRUD. `Titulo::getEditoriales()` carga el selector de editoriales.
- `controllers/CrudController.php` recibe las solicitudes desde `views/tiendas/` y `views/titulos/`, coordina con los modelos y redirige tras guardar. Los formularios de escritura usan POST y un token de sesión.
- `includes/` y las vistas compartidas forman el dashboard y el menú. La aplicación escapa los datos antes de mostrarlos como HTML.
- `index.php` consulta los totales y enlaza a los dos módulos.

## Desplegar en InfinityFree

1. Crea un alojamiento gratuito en el panel de InfinityFree y elige un subdominio.
2. En **MySQL Databases**, crea la base de datos. Abre phpMyAdmin desde el panel, selecciona el nombre asignado e importa `database/dblibreria.sql`. El archivo está preparado para importar dentro de la base seleccionada.
3. Copia `config/database.example.php` a `config/database.local.php`. Usa el host, puerto, nombre, usuario y contraseña de MySQL del panel. La contraseña queda fuera de Git mediante `.gitignore`.
4. Sube a `htdocs/` el contenido de `bookmanager/`, incluidos `assets/`, `config/`, `controllers/`, `includes/`, `models/`, `views/` e `index.php`. Conserva `config/.htaccess`. El archivo SQL se usa en phpMyAdmin y puede quedarse fuera de `htdocs`.
5. Abre el subdominio. Prueba crear, editar y eliminar un registro temporal por módulo. Captura el panel, las tablas importadas y el sitio con la barra de dirección visible.

## Descargar el código desde GitHub

```bash
git clone https://github.com/Erickluisgutierrez-L/ERICK_PROJECT.git bookmanager
```

Sigue los pasos de instalación local o de despliegue según el entorno.
