<?php
declare(strict_types=1);

abstract class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $path): never
    {
        redirect($path);
    }

    protected function isPost(): bool
    {
        return is_post();
    }

    protected function input(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $default;
    }
}

final class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $viewFile = BASE_PATH . '/app/views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'Vista no encontrada: ' . e($view);
            return;
        }
        extract($data, EXTR_SKIP);
        $flashSuccess = Session::flash('success');
        $flashError = Session::flash('error');
        $flashInfo = Session::flash('info');
        $currentUser = Auth::user();

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = BASE_PATH . '/app/views/' . str_replace('.', '/', $layout) . '.php';
            if (is_file($layoutFile)) {
                require $layoutFile;
                return;
            }
        }
        echo $content;
    }

    public static function partial(string $partial, array $data = []): void
    {
        $file = BASE_PATH . '/app/views/' . str_replace('.', '/', $partial) . '.php';
        if (!is_file($file)) return;
        extract($data, EXTR_SKIP);
        $currentUser = Auth::user();
        require $file;
    }
}
