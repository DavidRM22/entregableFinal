<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Factura;
use App\Models\Pedido;

class FacturasController extends Controller
{
    public function index(): void
    {
        $db           = Database::connection($this->config['db']);
        $pedidoModel  = new Pedido($db, $this->config);
        $facturaModel = new Factura($db, $this->config);

        $pedidos            = $pedidoModel->all();
        $facturas           = $facturaModel->all();
        $pedidoSeleccionado = (int)($_GET['pedido'] ?? ($pedidos[0]['id'] ?? 0));
        $facturaActual      = null;
        $pedidoActual       = null;

        foreach ($pedidos as $p) {
            if ((int)$p['id'] === $pedidoSeleccionado) { $pedidoActual = $p; break; }
        }
        if ($pedidoSeleccionado > 0) {
            $facturaActual = $facturaModel->findByPedido($pedidoSeleccionado);
        }

        $this->render('facturas/index', compact(
            'pedidos', 'facturas', 'pedidoSeleccionado', 'facturaActual', 'pedidoActual'
        ));
    }

    public function get(): void
    {
        $pedidoId     = (int)($_GET['pedido_id'] ?? 0);
        
        if ($pedidoId <= 0) {
            $this->json(['error' => 'ID inválido'], 400);
            return;
        }
        
        $db           = Database::connection($this->config['db']);
        $pedidoModel  = new Pedido($db, $this->config);
        $facturaModel = new Factura($db, $this->config);

        $pedido  = $pedidoModel->find($pedidoId);
        $factura = $facturaModel->findByPedido($pedidoId);

        $this->json(['pedido' => $pedido, 'factura' => $factura]);
    }

    public function generate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            if ($this->isAjax()) {
                $this->json(['error' => 'Método no permitido'], 405);
            } else {
                $this->redirect('facturas');
            }
            return;
        }

        try {
            $pedidoId = (int)($_POST['pedido_id'] ?? 0);
            $tipo     = in_array($_POST['tipo'] ?? '', ['boleta','factura']) ? $_POST['tipo'] : 'factura';

            if ($pedidoId <= 0) {
                throw new \RuntimeException('ID de pedido inválido');
            }

            $db           = Database::connection($this->config['db']);
            $facturaModel = new Factura($db, $this->config);
            $factura      = $facturaModel->createFromPedido($pedidoId, $tipo);

            if ($this->isAjax()) {
                $this->json(['ok' => true, 'factura' => $factura]);
                return;
            }
            $this->redirect('facturas&pedido=' . $pedidoId);
        } catch (\Throwable $e) {
            if ($this->isAjax()) {
                $this->json(['ok' => false, 'error' => $e->getMessage()], 500);
                return;
            }
            $this->redirect('facturas');
        }
    }
}
