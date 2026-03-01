<?php

namespace Core;

class Router
{
    private array $routes = [];
    private array $namedRoutes = [];

    public function get(string $path, $handler, ?string $name = null): self
    {
        return $this->add('GET', $path, $handler, $name);
    }

    public function post(string $path, $handler, ?string $name = null): self
    {
        return $this->add('POST', $path, $handler, $name);
    }

    private function add(string $method, string $path, $handler, ?string $name): self
    {
        $path = preg_replace('#/+#', '/', '/' . trim($path, '/'));
        $this->routes[] = [
            'method'  => $method,
            'path'    => $path,
            'handler' => $handler,
            'name'    => $name,
        ];
        if ($name !== null) {
            $this->namedRoutes[$name] = count($this->routes) - 1;
        }
        return $this;
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = preg_replace('#/+#', '/', '/' . trim($uri ?? '', '/'));

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $pattern = $this->pathToRegex($route['path']);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $handler = $route['handler'];
                if (is_array($handler)) {
                    [$class, $action] = $handler;

                    if (is_string($class) && !class_exists($class)) {
                        $class = "App\\Controllers\\{$class}";
                    }

                    $controller = new $class();
                    $controller->{$action}(...array_values($matches));
                    return;
                }
                if (is_callable($handler)) {
                    $handler(...$matches);
                    return;
                }
            }
        }

        http_response_code(404);
        if (file_exists(dirname(__DIR__) . '/public/404.html')) {
            readfile(dirname(__DIR__) . '/public/404.html');
        } else {
            echo '<h1>404 Not Found</h1>';
        }
    }

    private function pathToRegex(string $path): string
    {
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    public function url(string $name, array $params = []): string
    {
        if (!isset($this->namedRoutes[$name])) {
            return base_url();
        }
        $route = $this->routes[$this->namedRoutes[$name]];
        $path = $route['path'];
        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', (string) $value, $path);
        }
        return base_url(ltrim($path, '/'));
    }
}
