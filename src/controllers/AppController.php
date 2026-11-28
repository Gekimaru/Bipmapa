<?php

declare(strict_types=1);

namespace App\Controller;

use App\View\Html;

abstract class AppController
{
    /**
     * Renders public/views/<template>.html.php. Views receive the given variables plus
     * `$e` (HTML escaping helper) and `$active` (current nav path).
     *
     * @param array<string,mixed> $variables
     */
    protected function render(string $template, array $variables = []): void
    {
        $templatePath = dirname(__DIR__, 2) . '/public/views/' . $template . '.html.php';

        if (!is_file($templatePath)) {
            throw new \RuntimeException('View not found: ' . $template);
        }

        $e = Html::e(...);
        $active = $variables['active'] ?? '';
        extract($variables, EXTR_SKIP);
        require $templatePath;
    }
}
