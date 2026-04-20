<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;
    $rel  = substr($class, strlen($prefix));
    $file = dirname(__DIR__) . '/app/' . strtolower(str_replace('\\', '/', $rel)) . '.php';
    if (!file_exists($file))
        $file = dirname(__DIR__) . '/app/' . str_replace('\\', '/', $rel) . '.php';
    if (file_exists($file)) require $file;
});

$config = require dirname(__DIR__) . '/app/config/config.php';
$route  = $_GET['r'] ?? 'dashboard';

$routes = [
    'dashboard'              => [App\Controllers\DashboardController::class,  'index'],
    'dashboard/stats'        => [App\Controllers\DashboardController::class,  'stats'],
    'productos'              => [App\Controllers\ProductosController::class,   'index'],
    'productos/restock'      => [App\Controllers\ProductosController::class,   'restock'],
    'productos/search'       => [App\Controllers\ProductosController::class,   'search'],
    'productos/create'       => [App\Controllers\ProductosController::class,   'create'],
    'productos/create-cliente' => [App\Controllers\ProductosController::class, 'createCliente'],
    'pedidos'                => [App\Controllers\PedidosController::class,     'index'],
    'pedidos/create'         => [App\Controllers\PedidosController::class,     'create'],
    'pedidos/update-status'  => [App\Controllers\PedidosController::class,     'updateStatus'],
    'pedidos/stats'          => [App\Controllers\PedidosController::class,     'stats'],
    'pedidos/list'           => [App\Controllers\PedidosController::class,     'list'],
    'facturas'               => [App\Controllers\FacturasController::class,    'index'],
    'facturas/generate'      => [App\Controllers\FacturasController::class,    'generate'],
    'facturas/get'           => [App\Controllers\FacturasController::class,    'get'],
    'reportes'               => [App\Controllers\ReportesController::class,    'index'],
    'reportes/data'          => [App\Controllers\ReportesController::class,    'data'],
];

if (!isset($routes[$route])) {
    http_response_code(404);
    echo json_encode(['error' => 'Ruta no encontrada']);
    exit;
}

[$controllerClass, $method] = $routes[$route];
$controller = new $controllerClass($config);
$controller->$method();
