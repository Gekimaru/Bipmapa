<?php

declare(strict_types=1);

namespace App\Http;

final class NotFoundException extends HttpException
{
    public function __construct(string $message = 'Nie znaleziono strony.')
    {
        parent::__construct(404, $message);
    }
}
