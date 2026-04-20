<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Cliente extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM clientes ORDER BY nombre_razon_social')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM clientes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $maxId = (int)$this->db->query('SELECT COALESCE(MAX(id),0) FROM clientes')->fetchColumn();
        $newId = $maxId + 1;
        $stmt  = $this->db->prepare(
            'INSERT INTO clientes (id, documento_identidad, nombre_razon_social, email, direccion)
             VALUES (:id, :doc, :nombre, :email, :dir)'
        );
        $stmt->execute([
            'id'     => $newId,
            'doc'    => $data['documento_identidad'],
            'nombre' => $data['nombre_razon_social'],
            'email'  => $data['email'] ?? null,
            'dir'    => $data['direccion'] ?? null,
        ]);
        return $newId;
    }
}
