<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\HttpException;

final class ErrorController extends AppController
{
    public function http(HttpException $exception): void
    {
        $this->send($exception->statusCode(), $exception->getMessage(), $exception->headers());
    }

    public function internal(): void
    {
        $this->send(500, 'Wystąpił nieoczekiwany błąd serwera.', []);
    }

    /** @param array<string,string> $headers */
    private function send(int $status, string $message, array $headers): void
    {
        http_response_code($status);
        foreach ($headers as $name => $value) {
            header($name . ': ' . $value);
        }

        $titles = [
            400 => 'Nieprawidłowe żądanie',
            404 => 'Nie znaleziono strony',
            405 => 'Metoda niedozwolona',
            500 => 'Błąd serwera',
        ];

        $this->render($status === 404 ? 'not-found' : 'error', [
            'pageTitle' => $titles[$status] ?? 'Błąd',
            'active' => '',
            'status' => $status,
            'message' => $message,
        ]);
    }
}
