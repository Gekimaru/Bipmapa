<?php

declare(strict_types=1);

namespace App\Controller;

final class SecurityController extends AppController
{
    private const MIN_PASSWORD_LENGTH = 8;

    public function login(): void
    {
        if (!$this->isPost()) {
            $this->render('login', ['pageTitle' => 'Logowanie', 'active' => '/login', 'messages' => [], 'email' => '']);
            return;
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $messages = [];

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $messages[] = 'Podaj poprawny adres e-mail.';
        }

   

        if ($password === '') {
            $messages[] = 'Podaj hasło.';
        }

        if ($messages === []) {
            // TODO: pobrać użytkownika z bazy po e-mailu, sprawdzić password_verify(),
            // potem session_regenerate_id(true), zapisać $_SESSION['user_id'] i redirect('/').
            $messages[] = 'Logowanie nie jest jeszcze podłączone do bazy.';
        }else {
            http_response_code(422);
        }

        $this->render('login', [
            'pageTitle' => 'Logowanie',
            'active' => '/login',
            'messages' => $messages,
            'email' => $email,
        ]);
    }

    public function register(): void
    {
        if (!$this->isPost()) {
            $this->render('register', ['pageTitle' => 'Rejestracja', 'active' => '/login', 'messages' => [], 'email' => '', 'minPasswordLength' => self::MIN_PASSWORD_LENGTH]);
            return;
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

        $messages = [];

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $messages[] = 'Podaj poprawny adres e-mail.';
        }

        if (mb_strlen($password) < self::MIN_PASSWORD_LENGTH) {
            $messages[] = sprintf('Hasło musi mieć co najmniej %d znaków.', self::MIN_PASSWORD_LENGTH);
        }

        if ($password !== $passwordConfirm) {
            $messages[] = 'Hasła nie są takie same.';
        }

        if ($messages !== []) {
            http_response_code(422);
            $this->render('register', [
                'pageTitle' => 'Rejestracja',
                'active' => '/login',
                'minPasswordLength' => self::MIN_PASSWORD_LENGTH,
                'messages' => $messages,
                'email' => $email,
            ]);
            return;
        }

        // TODO: sprawdzić, czy e-mail nie jest zajęty, i zapisać użytkownika
        // z password_hash($password, PASSWORD_DEFAULT) w tabeli users.

        $this->redirect('/login');
    }

    private function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    private function redirect(string $path): never
    {
        header('Location: ' . $path, true, 303);
        exit;
    }
}
