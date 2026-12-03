<?php
declare(strict_types=1);

final class Tienda extends Modelo
{
    public function getAll(): array
    {
        return $this->execute('SELECT id_tienda, nombre_tienda, direccion, ciudad FROM tiendas ORDER BY nombre_tienda, id_tienda')->fetchAll();
    }

    public function getById(int $id): ?array
    {
        return $this->execute(
            'SELECT id_tienda, nombre_tienda, direccion, ciudad FROM tiendas WHERE id_tienda = :id',
            ['id' => $id]
        )->fetch() ?: null;
    }

    public function create(array $datos): void
    {
        $this->execute(
            'INSERT INTO tiendas (nombre_tienda, direccion, ciudad) VALUES (:nombre_tienda, :direccion, :ciudad)',
            $this->validate($datos)
        );
    }

    public function update(int $id, array $datos): void
    {
        $this->execute(
            'UPDATE tiendas SET nombre_tienda = :nombre_tienda, direccion = :direccion, ciudad = :ciudad WHERE id_tienda = :id',
            $this->validate($datos) + ['id' => $id]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM tiendas WHERE id_tienda = :id', ['id' => $id])->rowCount() > 0;
    }

    public function count(): int
    {
        return (int) $this->execute('SELECT COUNT(*) FROM tiendas')->fetchColumn();
    }

    private function validate(array $datos): array
    {
        return [
            'nombre_tienda' => $this->getText($datos, 'nombre_tienda', 'Nombre de la tienda', 100),
            'direccion' => $this->getText($datos, 'direccion', 'Dirección', 160, false),
            'ciudad' => $this->getText($datos, 'ciudad', 'Ciudad', 80, false),
        ];
    }
}
