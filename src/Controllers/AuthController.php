<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\SessionManager;
use App\Services\UserService;

class AuthController
{
    public static function login(): void
    {
        if (Request::isPost()) {

            $login = trim((string)Request::post('login', ''));
            $password = (string)Request::post('password', '');

            if ($login === '' || $password === '') {
                Controller::renderView('auth/login', [
                    'error' => 'Veuillez remplir tous les champs.'
                ]);
                return;
            }

            $user = UserService::getUserByEmail($login);

            if ($user === null || $user->getPassword() !== $password) {
                Controller::renderView('auth/login', [
                    'error' => 'Login ou mot de passe incorrect.'
                ]);
                return;
            }

            SessionManager::saveData(KEY_USERCONNECT, $user);
            Controller::redirectToRoute("inscription");
            return;
        }

        if (SessionManager::isConnect()) {
            Controller::redirectToRoute("inscription");
            return;
        }

        Controller::renderView('auth/login');
    }

    public static function logout(): void
    {
        SessionManager::removeData(KEY_USERCONNECT);
        Controller::redirectToRoute("");
    }
}
