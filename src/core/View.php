<?php

namespace App\Core;

class View
{
    protected static array $sections = [];
    protected static ?string $currentSection = null;

    public static function render(
        string $view,
        array $data = [],
        ?string $layout = 'main'
    ): void {

        extract($data);

        $viewPath = __DIR__ . "/../views/pages/{$view}.php";



        if (!file_exists($viewPath)) {
            throw new \Exception("Vista {$view} no encontrada.");
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }
 
        $layoutPath = __DIR__ . "/../views/layouts/{$layout}.php";

        if (!file_exists($layoutPath)) {
            throw new \Exception("Layout {$layout} no encontrado.");
        }

        require $layoutPath;
    }

    // ==============================
    // Secciones tipo Blade
    // ==============================

    public static function start(string $name): void
    {
        self::$currentSection = $name;
        ob_start();
    }

    public static function end(): void
    {
        self::$sections[self::$currentSection] = ob_get_clean();
        self::$currentSection = null;
    }

    public static function section(string $name, string $default = ''): string
    {
        return self::$sections[$name] ?? $default;
    }
}