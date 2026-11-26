<?php

declare(strict_types=1);

namespace App\View;

/** Output-escaping helper. Views get it as the `$e` callable (see AppController::render). */
final class Html
{
    public static function e(string|int|float|null $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
