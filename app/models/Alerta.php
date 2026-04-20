<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Alerta extends Model
{
    public function all(): array
    {
        // Get alerts from alertas table + low stock products (<=5)
        $alerts = $this->db->query('SELECT * FROM alertas ORDER BY fecha DESC')->fetchAll();
        
        $lowStock = $this->db->query(
            "SELECT id, nombre, stock_actual, stock_minimo, 'stock_bajo' as tipo, NOW() as fecha 
             FROM productos 
             WHERE stock_actual <= 5 
             ORDER BY stock_actual ASC"
        )->fetchAll();
        
        foreach ($lowStock as $p) {
            $alerts[] = [
                'id' => 'low_' . $p['id'],
                'tipo' => 'stock_bajo',
                'mensaje' => $p['nombre'] . ' tiene solo ' . $p['stock_actual'] . ' unidades',
                'fecha' => $p['fecha'],
                'producto_id' => $p['id']
            ];
        }
        
        return $alerts;
    }

    public function remove(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM alertas WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
