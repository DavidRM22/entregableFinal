<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Producto extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM productos ORDER BY nombre')->fetchAll();
    }

    public function search(string $q): array
    {
        if ($q === '') return $this->all();
        $stmt = $this->db->prepare(
            'SELECT * FROM productos
             WHERE nombre LIKE :q OR sku LIKE :q OR categoria LIKE :q OR precio_unitario LIKE :q
             ORDER BY nombre'
        );
        $stmt->execute(['q' => "%{$q}%"]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM productos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO productos (id, nombre, sku, stock_actual, stock_minimo, precio_unitario, categoria, fecha_actualizacion)
             VALUES (:id, :nombre, :sku, :stock_actual, :stock_minimo, :precio_unitario, :categoria, NOW())'
        );
        // Auto-generate id if not provided
        if (empty($data['id'])) {
            $maxId = (int)$this->db->query('SELECT COALESCE(MAX(id),0) FROM productos')->fetchColumn();
            $data['id'] = $maxId + 1;
        }
        $stmt->execute([
            'id'              => (int)$data['id'],
            'nombre'          => $data['nombre'],
            'sku'             => $data['sku'],
            'stock_actual'    => (int)$data['stock_actual'],
            'stock_minimo'    => (int)$data['stock_minimo'],
            'precio_unitario' => (float)$data['precio_unitario'],
            'categoria'       => $data['categoria'],
        ]);
        return (int)$data['id'];
    }

    public function restock(int $id, int $cantidad): void
    {
        $stmt = $this->db->prepare(
            'UPDATE productos SET stock_actual = stock_actual + :cantidad, fecha_actualizacion = NOW() WHERE id = :id'
        );
        $stmt->execute(['cantidad' => $cantidad, 'id' => $id]);

        // Limpiar alertas si el stock ya no es bajo (>5)
        $cleanup = $this->db->prepare(
            'DELETE FROM alertas WHERE producto_id = :id AND EXISTS (
                SELECT 1 FROM productos WHERE id = :id AND stock_actual > 5
            )'
        );
        $cleanup->execute(['id' => $id]);
    }

    public function ensureLowStockAlert(int $productoId): void
    {
        $stmt = $this->db->prepare('SELECT id, nombre, stock_actual, stock_minimo FROM productos WHERE id = :id');
        $stmt->execute(['id' => $productoId]);
        $producto = $stmt->fetch();

        if (!$producto || (int)$producto['stock_actual'] >= (int)$producto['stock_minimo']) return;

        $exists = $this->db->prepare('SELECT COUNT(*) FROM alertas WHERE producto_id = :id');
        $exists->execute(['id' => $productoId]);
        if ((int)$exists->fetchColumn() > 0) return;

        $insert = $this->db->prepare(
            'INSERT INTO alertas (producto_id, producto_nombre, stock_actual, fecha)
             VALUES (:producto_id, :producto_nombre, :stock_actual, NOW())'
        );
        $insert->execute([
            'producto_id'     => $productoId,
            'producto_nombre' => $producto['nombre'],
            'stock_actual'    => $producto['stock_actual'],
        ]);
    }
}
