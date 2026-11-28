<?php

declare(strict_types=1);

namespace App\Http;

final class MethodNotAllowedException extends HttpException
{
    /** @param list<string> $allowed */
    public function __construct(array $allowed)
    {
        parent::__construct(
            405,
            'Ta metoda HTTP nie jest dozwolona dla tego adresu.',
            ['Allow' => implode(', ', $allowed)],
        );
    }
}
