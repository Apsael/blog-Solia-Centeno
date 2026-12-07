<?php
declare(strict_types=1);

final class Router
{
    /** @var array<string, array{controller:string, action:string}> */
    private array $routes = [];

    public function get(string $path, string $controller, string $action): void
    {
        $this->routes['GET:' . $this->normalize($path)] = ['controller' => $controller, 'action' => $action];
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->routes['POST:' . $this->normalize($path)] = ['controller' => $controller, 'action' => $action];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
        // Support /blog-solia/public and /blog-solia root
        $projectBase = rtrim(str_replace('\\', '/', dirname($base)), '/');
        foreach ([$base, $projectBase] as $prefix) {
            if ($prefix !== '' && $prefix !== '/' && str_starts_with($path, $prefix)) {
                $candidate = substr($path, strlen($prefix)) ?: '/';
                $path = $candidate;
                break;
            }
        }
        $path = $this->normalize($path);
        $key = strtoupper($method) . ':' . $path;

        if (isset($this->routes[$key])) {
            $route = $this->routes[$key];
            $controllerName = $route['controller'];
            $action = $route['action'];
            (new $controllerName())->$action();
            return;
        }

        // Dynamic: /blog/{slug}
        if ($method === 'GET' && preg_match('#^/blog/([a-z0-9\-]+)$#', $path, $m)) {
            $_GET['slug'] = $m[1];
            (new BlogController())->show();
            return;
        }

        http_response_code(404);
        (new PageController())->notFound();
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '//' ? '/' : $path;
    }
}
