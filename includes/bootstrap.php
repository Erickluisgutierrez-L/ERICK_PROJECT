<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Modelo.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Titulo.php';

final class Web
{
    public static function escape(string|int|float|null $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrf(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function verifyCsrf(): void
    {
        $token = $_POST['csrf'] ?? null;
        if (!is_string($token) || !hash_equals(self::csrf(), $token)) {
            http_response_code(403);
            exit('El formulario caducó. Regresa a la página anterior, vuelve a cargarla e inténtalo otra vez.');
        }
    }

    public static function redirect(string $location, string $message): void
    {
        $_SESSION['flash'] = $message;
        header('Location: ' . $location, true, 303);
        exit;
    }
}

ini_set('display_errors', '0');
session_start([
    'use_strict_mode' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

set_exception_handler(static function (Throwable $error): void {
    error_log($error::class . ': ' . $error->getMessage());
    http_response_code(500);
    exit('BookManager encontró un problema. Verifica la configuración de la base de datos y el registro de PHP.');
});
