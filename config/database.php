<?php
declare(strict_types=1);

final class Database
{
    private ?PDO $pdo = null;

    public function connect(): PDO
    {
        if ($this->pdo !== null) {
            return $this->pdo;
        }

        $file = __DIR__ . '/database.local.php';
        $config = is_file($file) ? require $file : [
            'host' => '127.0.0.1',
            'port' => 3306,
            'name' => 'dblibreria',
            'user' => 'root',
            'password' => '',
        ];

        $this->pdo = new PDO(
            sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $config['host'], $config['port'], $config['name']),
            $config['user'],
            $config['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        return $this->pdo;
    }
}
