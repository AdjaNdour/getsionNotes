<?php

require_once PATHBASE . "/src/Services/UserService.php";
require_once PATHBASE . "/src/Core/SessionManager.php";
require_once PATHBASE . "/src/Core/Controller.php";

class AuthController
{
    public function login(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

            $login = trim($_POST['login'] ?? '');
            $password = $_POST['password'] ?? '';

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

    public function logout(): void
    {
        SessionManager::removeData(KEY_USERCONNECT);
        Controller::redirectToRoute("");
    }
}
