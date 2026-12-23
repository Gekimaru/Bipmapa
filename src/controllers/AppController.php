<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\Request;
use App\View\Component;
use App\View\Html;

abstract class AppController
{
    public function __construct(protected readonly Request $request)
    {
        
    }

    /**
     * Renders public/views/<template>.html.php inside public/views/layout.html.php.
     * The view only produces the page body; the layout owns the whole document (<html>, <head>, <body>).
     * Views and the layout receive the given variables plus `$e` (HTML escaping helper),
     * `$component` (renders a standalone component, see App\View\Component) and `$active`
     * (current nav path); the layout also gets `$content` (the rendered view).
     *
     * @param array<string,mixed> $variables
    */
    protected function render(string $template, array $variables = []): void
    {
        $viewsPath = dirname(__DIR__, 2) . '/public/views/';
        $templatePath = $viewsPath . $template . '.html.php';

        if (!is_file($templatePath)) {
            throw new \RuntimeException('View not found: ' . $template);
        }

        $e = Html::e(...);
        $component = Component::render(...);
        $active = $variables['active'] ?? '';
        extract($variables, EXTR_SKIP);

        // Render the view into a buffer first, so a failing view never sends half a page.
        ob_start();
        try {
            require $templatePath;
            $content = ob_get_clean();
        } catch (\Throwable $throwable) {
            ob_end_clean();
            throw $throwable;
        }

        require $viewsPath . 'layout.html.php';
    }
}
