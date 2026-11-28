<?php

declare(strict_types=1);

namespace App;

use App\Controller\AppController;
use App\Http\BadRequestException;
use App\Http\MethodNotAllowedException;
use App\Http\NotFoundException;

final class Routing
{
    /** @var list<array{method:string,pattern:string,controller:class-string,action:string}> */
    private array $routes = [];

    public function get(string $path, string $controller, string $action): void
    {
        $this->add('GET', $path, $controller, $action);
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->add('POST', $path, $controller, $action);
    }

    private function add(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $this->createPattern($path),
            'controller' => $controller,
            'action' => $action,
        ];
    }

    /**
     * Splits the path into segments. Plain segments are quoted, a segment like {id} becomes a named
     * group matching any non-empty text without "/". The value is validated later (400 instead of 404).
     */
    private function createPattern(string $path): string
    {
        $parts = explode('/', $path);

        foreach ($parts as &$part) {
            if (str_starts_with($part, '{') && str_ends_with($part, '}')) {
                $part = '(?P<' . trim($part, '{}') . '>[^/]+)';
                continue;
            }
            $part = preg_quote($part, '~');
        }
        unset($part);

        return '~^' . implode('/', $parts) . '$~';
    }

    /**
     * @throws NotFoundException         no route matches the path
     * @throws MethodNotAllowedException path known, but not for this method
     * @throws BadRequestException       path parameter ({id}) is malformed
     */
    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        $allowed = [];
        $matched = null;
        $matches = [];

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $path, $found)) {
                continue;
            }
            $allowed[] = $route['method'];
            if ($route['method'] === $method && $matched === null) {
                $matched = $route;
                $matches = $found;
            }
        }

        if ($allowed === []) {
            throw new NotFoundException();
        }
        if ($matched === null) {
            throw new MethodNotAllowedException(array_values(array_unique($allowed)));
        }

        $parameters = [];
        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $parameters[$key] = $this->castParameter($key, (string) $value);
            }
        }

        $controllerClass = $matched['controller'];
        $controller = new $controllerClass();

        if (!$controller instanceof AppController) {
            throw new \RuntimeException('Invalid controller');
        }

        $controller->{$matched['action']}(...$parameters);
    }

    private function castParameter(string $name, string $value): int|string
    {
        if ($name === 'id' || str_ends_with($name, 'Id')) {
            if (!ctype_digit($value) || strlen($value) > 9 || (int) $value < 1) {
                throw new BadRequestException('Identyfikator musi być dodatnią liczbą całkowitą.');
            }
            return (int) $value;
        }

        return $value;
    }
}
