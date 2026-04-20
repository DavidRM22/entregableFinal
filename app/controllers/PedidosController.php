<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;

class PedidosController extends Controller
{
    public function index(): void
    {
        $db            = Database::connection($this->config['db']);
        $pedidoModel   = new Pedido($db, $this->config);
        $clienteModel  = new Cliente($db, $this->config);
        $productoModel = new Producto($db, $this->config);

        $pedidos   = $pedidoModel->all();
        $clientes  = $clienteModel->all();
        $productos = $productoModel->all();

        $this->render('pedidos/index', compact('pedidos', 'clientes', 'productos'));
    }

    public function list(): void
    {
        $db          = Database::connection($this->config['db']);
        $pedidoModel = new Pedido($db, $this->config);
        $this->json($pedidoModel->all());
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->isAjax() ? $this->json(['error' => 'Método no permitido'], 405) : $this->redirect('pedidos');
        }

        $clienteId   = (int)($_POST['cliente_id'] ?? 0);
        $productoIds = $_POST['producto_id'] ?? [];
        $cantidades  = $_POST['cantidad'] ?? [];
        $items       = [];

        foreach ($productoIds as $i => $pid) {
            $cantidad = (int)($cantidades[$i] ?? 0);
            if ((int)$pid > 0 && $cantidad > 0) {
                $items[] = ['producto_id' => (int)$pid, 'cantidad' => $cantidad];
            }
        }

        if ($clienteId <= 0 || empty($items)) {
            $this->isAjax() ? $this->json(['error' => 'Datos inválidos'], 422) : $this->redirect('pedidos');
            return;
        }

        $db            = Database::connection($this->config['db']);
        $pedidoModel   = new Pedido($db, $this->config);
        $productoModel = new Producto($db, $this->config);

        try {
            $pedidoId = $pedidoModel->create($clienteId, $items);
            foreach ($items as $item) {
                $productoModel->ensureLowStockAlert($item['producto_id']);
            }
            if ($this->isAjax()) {
                $this->json(['ok' => true, 'pedido_id' => $pedidoId]);
            }
            $this->redirect('facturas&pedido=' . $pedidoId);
        } catch (\Throwable $e) {
            if ($this->isAjax()) {
                $this->json(['error' => $e->getMessage()], 422);
            }
            $this->redirect('pedidos');
        }
    }

    public function updateStatus(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->isAjax() ? $this->json(['error' => 'Método no permitido'], 405) : $this->redirect('pedidos');
        }

        $id     = (int)($_POST['pedido_id'] ?? 0);
        $estado = (string)($_POST['estado'] ?? 'Procesando');

        $db          = Database::connection($this->config['db']);
        $pedidoModel = new Pedido($db, $this->config);
        $pedidoModel->updateStatus($id, $estado);

        if ($this->isAjax()) {
            $this->json(['ok' => true]);
        }
        $this->redirect('pedidos');
    }

    public function stats(): void
    {
        $db          = Database::connection($this->config['db']);
        $pedidoModel = new Pedido($db, $this->config);
        $pedidos     = $pedidoModel->all();

        $this->json([
            'total'      => count($pedidos),
            'procesando' => count(array_filter($pedidos, fn($p) => $p['estado'] === 'Procesando')),
            'entregados' => count(array_filter($pedidos, fn($p) => $p['estado'] === 'Entregado')),
            'ingresos'   => array_sum(array_map(fn($p) => (float)$p['total_pagar'], $pedidos)),
        ]);
    }
}
