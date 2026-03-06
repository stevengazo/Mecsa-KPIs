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

        // ==============================
        // Render de la vista con captura de errores
        // ==============================

        ob_start();

        try {

            if (!file_exists($viewPath)) {

                echo "
                    <div style='padding:40px;font-family:Arial'>
                        <h1 style='color:red'>Error de Vista</h1>
                        <p>La vista <strong>{$view}</strong> no fue encontrada.</p>
                        <p>Ruta buscada:</p>
                        <code>{$viewPath}</code>
                    </div>
                ";

            } else {

                require $viewPath;

            }

        } catch (\Throwable $e) {

            echo "
                <div style='padding:40px;font-family:Arial'>
                    <h1 style='color:red'>Error en la Vista</h1>
                    <p><strong>Mensaje:</strong> {$e->getMessage()}</p>
                    <p><strong>Archivo:</strong> {$e->getFile()}</p>
                    <p><strong>Línea:</strong> {$e->getLine()}</p>
                </div>
            ";

        }

        $content = ob_get_clean();

        // ==============================
        // Sin layout
        // ==============================

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutPath = __DIR__ . "/../views/layouts/{$layout}.php";

        // ==============================
        // Si el layout no existe
        // ==============================

        if (!file_exists($layoutPath)) {

            echo "
                <div style='padding:40px;font-family:Arial'>
                    <h1 style='color:red'>Error de Layout</h1>
                    <p>El layout <strong>{$layout}</strong> no fue encontrado.</p>
                    <code>{$layoutPath}</code>
                </div>
                <hr>
                {$content}
            ";

            return;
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