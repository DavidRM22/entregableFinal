<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Alerta;
use App\Models\Factura;
use App\Models\Pedido;
use App\Models\Producto;

class DashboardController extends Controller
{
    public function index(): void
    {
        $db            = Database::connection($this->config['db']);
        $pedidoModel   = new Pedido($db, $this->config);
        $productoModel = new Producto($db, $this->config);
        $alertaModel   = new Alerta($db, $this->config);

        $pedidos   = $pedidoModel->all();
        $productos = $productoModel->all();
        $alertas   = $alertaModel->all();

        $mesActual  = date('Y-m');
        $ventasMes  = array_sum(array_map(
            static fn($p) => str_starts_with($p['fecha_pedido'], $mesActual) ? (float)$p['total_pagar'] : 0,
            $pedidos
        ));
        $procesando = count(array_filter($pedidos, static fn($p) => $p['estado'] === 'Procesando'));
        $stockTotal = array_sum(array_map(static fn($p) => (int)$p['stock_actual'], $productos));

        // Ventas por mes (últimos 6 meses)
        $ventasPorMes = $this->ventasPorMes($pedidos);
        $ventasPorDia = $this->ventasPorDia($pedidos);
        $ventasPorHora = $this->ventasPorHora($pedidos);

        // Distribución de estados
        $estadosDist = array_count_values(array_column($pedidos, 'estado'));

        // Stock por categoría
        $stockCat = [];
        foreach ($productos as $p) {
            $cat = $p['categoria'];
            $stockCat[$cat] = ($stockCat[$cat] ?? 0) + (int)$p['stock_actual'];
        }

        $stockBajo = $this->stockBajo($productos);
        $comparativaSemanal = $this->comparativaSemanal($pedidos);

        $this->render('dashboard/index', compact(
            'pedidos', 'productos', 'alertas',
            'ventasMes', 'procesando', 'stockTotal',
            'ventasPorMes', 'ventasPorDia', 'ventasPorHora',
            'estadosDist', 'stockCat', 'stockBajo', 'comparativaSemanal'
        ));
    }

    public function stats(): void
    {
        $db            = Database::connection($this->config['db']);
        $pedidoModel   = new Pedido($db, $this->config);
        $productoModel = new Producto($db, $this->config);
        $alertaModel   = new Alerta($db, $this->config);

        $pedidos   = $pedidoModel->all();
        $productos = $productoModel->all();
        $alertas   = $alertaModel->all();

        $mesActual = date('Y-m');
        $ventasMes = array_sum(array_map(
            static fn($p) => str_starts_with($p['fecha_pedido'], $mesActual) ? (float)$p['total_pagar'] : 0,
            $pedidos
        ));

        // Stock por categoría
        $stockCat = [];
        foreach ($productos as $p) {
            $cat = $p['categoria'];
            $stockCat[$cat] = ($stockCat[$cat] ?? 0) + (int)$p['stock_actual'];
        }

        $this->json([
            'ventasMes'    => $ventasMes,
            'procesando'   => count(array_filter($pedidos, static fn($p) => $p['estado'] === 'Procesando')),
            'stockTotal'   => array_sum(array_map(static fn($p) => (int)$p['stock_actual'], $productos)),
            'alertas'      => count($alertas),
            'ventasPorMes' => $this->ventasPorMes($pedidos),
            'estadosDist'  => array_count_values(array_column($pedidos, 'estado')),
            'stockCat'     => $stockCat,
            'pedidos'      => $pedidos,
        ]);
    }

    private function ventasPorMes(array $pedidos): array
    {
        $meses = [];
        foreach ($pedidos as $p) {
            $key = substr($p['fecha_pedido'], 0, 7);
            if (!isset($meses[$key])) {
                $meses[$key] = 0;
            }
            $meses[$key] += (float)$p['total_pagar'];
        }
        ksort($meses);
        $result = [];
        foreach ($meses as $key => $total) {
            $label = date('M Y', strtotime($key . '-01'));
            $result[] = ['label' => $label, 'total' => $total];
        }
        return $result;
    }

    private function ventasPorDia(array $pedidos): array
    {
        $dias = [];
        foreach ($pedidos as $p) {
            $key = substr($p['fecha_pedido'], 0, 10);
            if (!isset($dias[$key])) {
                $dias[$key] = 0;
            }
            $dias[$key] += (float)$p['total_pagar'];
        }
        ksort($dias);
        $result = [];
        foreach ($dias as $key => $total) {
            $label = date('d M', strtotime($key));
            $result[] = ['label' => $label, 'total' => $total];
        }
        return array_slice($result, -7);
    }

    private function ventasPorHora(array $pedidos): array
    {
        $hoy = date('Y-m-d');
        $horas = [];
        for ($h = 8; $h <= 22; $h++) {
            $horas[sprintf('%02d:00', $h)] = 0;
        }
        foreach ($pedidos as $p) {
            if (substr($p['fecha_pedido'], 0, 10) === $hoy) {
                $hora = substr($p['fecha_pedido'], 11, 2) . ':00';
                if (isset($horas[$hora])) {
                    $horas[$hora] += (float)$p['total_pagar'];
                }
            }
        }
        $result = [];
        foreach ($horas as $hora => $total) {
            $result[] = ['label' => $hora, 'total' => $total];
        }
        return $result;
    }

    private function stockBajo(array $productos): array
    {
        $bajo = array_filter($productos, fn($p) => (int)$p['stock_actual'] <= 5);
        usort($bajo, fn($a, $b) => (int)$a['stock_actual'] - (int)$b['stock_actual']);
        return array_slice($bajo, 0, 5);
    }

    private function comparativaSemanal(array $pedidos): array
    {
        $semanaActual = [];
        $semanaAnterior = [];
        
        for ($i = 0; $i < 7; $i++) {
            $fecha = date('Y-m-d', strtotime("-$i days"));
            $fechaAnt = date('Y-m-d', strtotime("-" . ($i + 7) . " days"));
            $semanaActual[$fecha] = 0;
            $semanaAnterior[$fechaAnt] = 0;
        }
        
        foreach ($pedidos as $p) {
            $fecha = substr($p['fecha_pedido'], 0, 10);
            if (isset($semanaActual[$fecha])) {
                $semanaActual[$fecha] += (float)$p['total_pagar'];
            }
            if (isset($semanaAnterior[$fecha])) {
                $semanaAnterior[$fecha] += (float)$p['total_pagar'];
            }
        }
        
        return [
            'labels' => ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
            'actual' => array_reverse(array_values($semanaActual)),
            'anterior' => array_reverse(array_values($semanaAnterior))
        ];
    }
}
