<?php
declare(strict_types=1);

abstract class Modelo
{
    public function __construct(private PDO $db)
    {
    }

    abstract public function getAll(): array;
    abstract public function getById(int $id): ?array;
    abstract public function create(array $datos): void;
    abstract public function update(int $id, array $datos): void;
    abstract public function delete(int $id): bool;
    abstract public function count(): int;

    protected function execute(string $sql, array $values = []): PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($values);

        return $statement;
    }

    protected function getText(array $datos, string $field, string $label, int $max, bool $required = true): ?string
    {
        $text = trim(is_string($datos[$field] ?? null) ? $datos[$field] : '');
        if ($text === '') {
            if ($required) {
                throw new DomainException('Completa el campo «' . $label . '».');
            }
            return null;
        }

        if (!mb_check_encoding($text, 'UTF-8') || mb_strlen($text, 'UTF-8') > $max) {
            throw new DomainException('El campo «' . $label . '» admite hasta ' . $max . ' caracteres válidos.');
        }

        return $text;
    }
}
