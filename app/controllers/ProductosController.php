<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Cliente;
use App\Models\Producto;

class ProductosController extends Controller
{
    public function index(): void
    {
        $db            = Database::connection($this->config['db']);
        $productoModel = new Producto($db, $this->config);
        $clienteModel  = new Cliente($db, $this->config);
        $q             = trim($_GET['q'] ?? '');
        $productos     = $productoModel->search($q);
        $clientes      = $clienteModel->all();

        $this->render('productos/index', compact('productos', 'q', 'clientes'));
    }

    public function search(): void
    {
        $db            = Database::connection($this->config['db']);
        $productoModel = new Producto($db, $this->config);
        $q             = trim($_GET['q'] ?? '');
        $this->json($productoModel->search($q));
    }

    public function restock(): void
    {
        $id       = (int)($_POST['id'] ?? 0);
        $cantidad = (int)($_POST['cantidad'] ?? 50);
        if ($cantidad < 1) $cantidad = 1;

        $db            = Database::connection($this->config['db']);
        $productoModel = new Producto($db, $this->config);
        $productoModel->restock($id, $cantidad);

        if ($this->isAjax()) {
            $producto = $productoModel->find($id);
            $this->json(['ok' => true, 'stock' => (int)($producto['stock_actual'] ?? 0), 'nombre' => $producto['nombre'] ?? '']);
        }
        $this->redirect('productos');
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->isAjax() ? $this->json(['error' => 'Método no permitido'], 405) : $this->redirect('productos');
            return;
        }
        $data = [
            'nombre'          => trim($_POST['nombre'] ?? ''),
            'sku'             => trim($_POST['sku'] ?? ''),
            'stock_actual'    => (int)($_POST['stock_actual'] ?? 0),
            'stock_minimo'    => (int)($_POST['stock_minimo'] ?? 5),
            'precio_unitario' => (float)($_POST['precio_unitario'] ?? 0),
            'categoria'       => trim($_POST['categoria'] ?? ''),
        ];
        if (!$data['nombre'] || !$data['sku'] || !$data['categoria']) {
            $this->isAjax() ? $this->json(['error' => 'Campos requeridos incompletos'], 422) : $this->redirect('productos');
            return;
        }
        try {
            $db            = Database::connection($this->config['db']);
            $productoModel = new Producto($db, $this->config);
            $id            = $productoModel->create($data);
            if ($this->isAjax()) $this->json(['ok' => true, 'id' => $id]);
            $this->redirect('productos');
        } catch (\Throwable $e) {
            $this->isAjax() ? $this->json(['error' => $e->getMessage()], 422) : $this->redirect('productos');
        }
    }

    public function createCliente(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Método no permitido'], 405);
            return;
        }
        $data = [
            'documento_identidad' => trim($_POST['documento_identidad'] ?? ''),
            'nombre_razon_social' => trim($_POST['nombre_razon_social'] ?? ''),
            'email'               => trim($_POST['email'] ?? ''),
            'direccion'           => trim($_POST['direccion'] ?? ''),
        ];
        if (!$data['documento_identidad'] || !$data['nombre_razon_social']) {
            $this->json(['error' => 'Documento y nombre son requeridos'], 422);
            return;
        }
        try {
            $db           = Database::connection($this->config['db']);
            $clienteModel = new Cliente($db, $this->config);
            $id           = $clienteModel->create($data);
            $this->json(['ok' => true, 'id' => $id, 'nombre' => $data['nombre_razon_social']]);
        } catch (\Throwable $e) {
            $this->json(['error' => $e->getMessage()], 422);
        }
    }
}
