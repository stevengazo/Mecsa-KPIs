<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);

        $viewPath = __DIR__ . "/../views/pages/{$view}.php";
        $layoutPath = __DIR__ . "/../views/layouts/{$layout}.php";

        if (!file_exists($viewPath)) {
            throw new \Exception("Vista {$view} no encontrada.");
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require $layoutPath;
    }
}