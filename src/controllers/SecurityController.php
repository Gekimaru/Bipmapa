<?php

declare(strict_types=1);

namespace App\Controller;

use App\Validation\Validator;

final class SecurityController extends AppController
{
    private const MIN_PASSWORD_LENGTH = 8;

    public function login(): void
    {

        if (!$this->request->isPost()) {
            $this->render('login', ['pageTitle' => 'Logowanie', 'active' => '/login', 'messages' => [], 'errors' => [], 'email' => '']);
            return;
        }

        $email = trim($this->request->post('email'));
        $password = $this->request->post('password');

        $messages = [];
        $errors = [];

        $validator = (new Validator([
            'email' => $email,
            'password' => $password,
        ]))
            ->email('email')
            ->required('password', "Podaj hasło.");


        if (!$validator->isValid()) {
            http_response_code(422);
            $errors = $validator->errors();       
        } else {
            $messages[] = 'Logowanie nie jest jeszcze podłączone do bazy.';
        }

        // TODO: pobrać użytkownika z bazy po e-mailu, sprawdzić password_verify(),
        // potem session_regenerate_id(true), zapisać $_SESSION['user_id'] i redirect('/').
        $this->render('login', [
            'pageTitle' => 'Logowanie',
            'active' => '/login',
            'messages' => $messages,
            'errors' => $errors,
            'email' => $email,
        ]);
    }

    public function register(): void
    {
        
        if (!$this->request->isPost()) {
            $this->render('register', ['pageTitle' => 'Rejestracja', 'active' => '/login', 'errors' => [], 'email' => '', 'minPasswordLength' => self::MIN_PASSWORD_LENGTH]);
            return;
        }

        $email = trim($this->request->post('email'));
        $password = $this->request->post('password');
        $passwordConfirm = $this->request->post('password_confirm');

        $validator = (new Validator([
            'email' => $email,
            'password' => $password,
            'password_confirm' => $passwordConfirm,
        ]))
            ->email('email')
            ->minLength('password', self::MIN_PASSWORD_LENGTH)
            ->same('password_confirm', 'password', 'Hasła nie są takie same.');
            
        if (!$validator->isValid()) {
            http_response_code(422);
            $this->render('register', [
                'pageTitle' => 'Rejestracja',
                'active' => '/login',
                'minPasswordLength' => self::MIN_PASSWORD_LENGTH,
                'errors' => $validator->errors(),
                'email' => $email,
            ]);
            return;
        }

        // TODO: sprawdzić, czy e-mail nie jest zajęty, i zapisać użytkownika
        // z password_hash($password, PASSWORD_DEFAULT) w tabeli users.

        $this->redirect('/login');
    }


    private function redirect(string $path): never
    {
        header('Location: ' . $path, true, 303);
        exit;
    }
}
