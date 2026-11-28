<?php

declare(strict_types=1);

namespace App\View;

/**
 * Renders a standalone component from public/views/components/<name>.html.php.
 *
 * A component sees only the props passed to it (plus the `$e` escaping helper), never the variables
 * of the page or layout that uses it, and returns complete HTML: every element it opens it also closes.
 */
final class Component
{
    /** @param array<string,mixed> $props */
    public static function render(string $name, array $props = []): string
    {
        if (preg_match('/^[a-z][a-z0-9-]*$/', $name) !== 1) {
            throw new \InvalidArgumentException('Invalid component name: ' . $name);
        }

        $path = dirname(__DIR__, 2) . '/public/views/components/' . $name . '.html.php';
        if (!is_file($path)) {
            throw new \RuntimeException('Component not found: ' . $name);
        }

        return self::capture($path, $props);
    }

    /**
     * Static method = isolated scope: the template can use only $props (extracted) and $e.
     *
     * @param array<string,mixed> $props
     */
    private static function capture(string $path, array $props): string
    {
        $e = Html::e(...);
        extract($props, EXTR_SKIP);

        ob_start();
        try {
            require $path;
        } catch (\Throwable $throwable) {
            ob_end_clean();
            throw $throwable;
        }

        return (string) ob_get_clean();
    }
}
