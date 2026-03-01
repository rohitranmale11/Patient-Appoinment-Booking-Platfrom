<?php

namespace Core;

class Controller
{
    protected function render(string $view, array $data = [], ?string $layout = 'main'): void
    {
        extract($data);
        $content = $this->captureView($view, $data);
        $layoutFile = dirname(__DIR__) . '/app/views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            include $layoutFile;
        } else {
            echo $content;
        }
    }

    protected function captureView(string $view, array $data = []): string
    {
        extract($data);
        $file = dirname(__DIR__) . '/app/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($file)) {
            throw new \RuntimeException("View not found: {$view}");
        }
        ob_start();
        include $file;
        return ob_get_clean();
    }

    protected function json($data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
}
