<?php
declare(strict_types=1);

final class Titulo extends Modelo
{
    public function getAll(): array
    {
        return $this->execute(
            'SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, p.nombre_pub
             FROM titulos t LEFT JOIN publicadores p ON p.id_pub = t.id_pub ORDER BY t.titulo, t.id_titulo'
        )->fetchAll();
    }

    public function getById(int $id): ?array
    {
        return $this->execute(
            'SELECT id_titulo, titulo, tipo, id_pub, precio FROM titulos WHERE id_titulo = :id',
            ['id' => $id]
        )->fetch() ?: null;
    }

    public function create(array $datos): void
    {
        $this->execute(
            'INSERT INTO titulos (titulo, tipo, id_pub, precio) VALUES (:titulo, :tipo, :id_pub, :precio)',
            $this->validate($datos)
        );
    }

    public function update(int $id, array $datos): void
    {
        $this->execute(
            'UPDATE titulos SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub, precio = :precio WHERE id_titulo = :id',
            $this->validate($datos) + ['id' => $id]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute('DELETE FROM titulos WHERE id_titulo = :id', ['id' => $id])->rowCount() > 0;
    }

    public function count(): int
    {
        return (int) $this->execute('SELECT COUNT(*) FROM titulos')->fetchColumn();
    }

    public function getEditoriales(): array
    {
        return $this->execute('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub, id_pub')->fetchAll();
    }

    public function countEditoriales(): int
    {
        return (int) $this->execute('SELECT COUNT(*) FROM publicadores')->fetchColumn();
    }

    private function validate(array $datos): array
    {
        $titulo = $this->getText($datos, 'titulo', 'Título del libro', 160);
        $tipo = $this->getText($datos, 'tipo', 'Género', 60, false);
        $precio = $this->getText($datos, 'precio', 'Precio', 12);
        if (!preg_match('/^\d{1,8}(?:[.,]\d{1,2})?$/D', $precio)) {
            throw new DomainException('Escribe un precio entre 0 y 99999999.99 con hasta dos decimales.');
        }

        $editorial = filter_var($datos['id_pub'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$editorial || !$this->execute('SELECT id_pub FROM publicadores WHERE id_pub = :id', ['id' => $editorial])->fetchColumn()) {
            throw new DomainException('Selecciona una editorial disponible.');
        }

        return ['titulo' => $titulo, 'tipo' => $tipo, 'id_pub' => $editorial, 'precio' => str_replace(',', '.', $precio)];
    }
}
