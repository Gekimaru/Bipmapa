<?php

declare(strict_types=1);

namespace App\Http;

/** One incoming HTTP request. Controllers read input only from here, never from $_GET, $_POST or $_SERVER. */
final class Request
{
    /**
     * @param array<string,mixed> $query values from the URL (?q=...)
     * @param array<string,mixed> $post  values from a submitted form
     */
    public function __construct(
        private readonly string $method,
        private readonly string $uri,
        private readonly array $query = [],
        private readonly array $post = [],
    ) {
    }

    public static function fromGlobals(): self
    {
        return new self($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'], $_GET, $_POST);
    }

    public function method(): string
    {
        return $this->method;
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    /** The URL path without "?..." and without a slash at the end ("/" stays "/"). */
    public function path(): string
    {
        $path = parse_url($this->uri, PHP_URL_PATH) ?: '/';

        return $path === '/' ? $path : rtrim($path, '/');
    }

    /** A value from the URL. It can be an array (cpv[]=1), so the caller checks the type. */
    public function query(string $name, mixed $default = null): mixed
    {
        return $this->query[$name] ?? $default;
    }

    /** A text field from a form. Missing or non-text values become ''. */
    public function post(string $name): string
    {
        $value = $this->post[$name] ?? '';

        return is_string($value) ? $value : '';
    }
}
