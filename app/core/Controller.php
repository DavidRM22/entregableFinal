<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $config   = $this->config;
        $pageCss  = '';
        $pageTitle = '';

        // Nav helpers: load pedidos for badge count
        try {
            $db = Database::connection($this->config['db']);
            $pedidosNav = $db->query('SELECT estado FROM pedidos')->fetchAll();
            $alertasNav = $db->query('SELECT id FROM alertas')->fetchAll();
        } catch (\Throwable) {
            $pedidosNav = [];
            $alertasNav = [];
        }

        ob_start();
        require $this->config['base_path'] . '/app/views/' . $view . '.php';
        $content = ob_get_clean();

        require $this->config['base_path'] . '/app/views/layouts/main.php';
    }

    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    protected function redirect(string $route): void
    {
        header('Location: ?r=' . $route);
        exit;
    }
}
