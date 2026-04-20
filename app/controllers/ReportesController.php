<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Pedido;
use App\Models\Producto;

class ReportesController extends Controller
{
    public function index(): void
    {
        $data = $this->buildData();
        $this->render('reportes/index', $data);
    }

    public function data(): void
    {
        $this->json($this->buildData());
    }

    private function buildData(): array
    {
        $db            = Database::connection($this->config['db']);
        $pedidoModel   = new Pedido($db, $this->config);
        $productoModel = new Producto($db, $this->config);

        $pedidos   = $pedidoModel->all();
        $productos = $productoModel->all();

        $ventasTotales = array_sum(array_map(static fn($p) => (float)$p['total_pagar'], $pedidos));
        $igvTotal      = array_sum(array_map(static fn($p) => (float)$p['total_impuestos'], $pedidos));

        // Ventas por mes (últimos 6)
        $ventasPorMes = [];
        for ($i = 5; $i >= 0; $i--) {
            $key   = date('Y-m', strtotime("-{$i} months"));
            $label = date('M', strtotime("-{$i} months"));
            $total = array_sum(array_map(
                static fn($p) => str_starts_with($p['fecha_pedido'], $key) ? (float)$p['total_pagar'] : 0,
                $pedidos
            ));
            $ventasPorMes[] = ['label' => $label, 'total' => $total];
        }

        // Top productos
        $ventasPorProducto = [];
        foreach ($pedidos as $pedido) {
            foreach ($pedido['detalles'] as $d) {
                $pid = (int)$d['producto_id'];
                $ventasPorProducto[$pid] = ($ventasPorProducto[$pid] ?? 0) + (int)$d['cantidad'];
            }
        }

        $masVendidos = [];
        foreach ($productos as $producto) {
            $pid = (int)$producto['id'];
            $producto['vendido'] = $ventasPorProducto[$pid] ?? 0;
            $masVendidos[] = $producto;
        }
        usort($masVendidos, static fn($a, $b) => $b['vendido'] <=> $a['vendido']);
        $masVendidos = array_slice($masVendidos, 0, 5);

        // Ventas por categoría
        $ventasCat = [];
        foreach ($pedidos as $pedido) {
            foreach ($pedido['detalles'] as $d) {
                foreach ($productos as $p) {
                    if ((int)$p['id'] === (int)$d['producto_id']) {
                        $cat = $p['categoria'];
                        $ventasCat[$cat] = ($ventasCat[$cat] ?? 0) + (float)$d['subtotal'];
                        break;
                    }
                }
            }
        }

        return compact('pedidos', 'ventasTotales', 'igvTotal', 'masVendidos', 'ventasPorMes', 'ventasCat');
    }
}
