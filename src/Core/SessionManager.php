<?php

namespace App\Core;

use App\Models\Entities\Utilisateur;

if (!defined('KEY_USERCONNECT')) {
    define('KEY_USERCONNECT', 'userConnect');
}

class SessionManager
{
    private function __construct() {}


    public static function sessionStart(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function getData(string $key): mixed
    {
        return $_SESSION[$key] ?? null;;
    }

    public static function saveData(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function isConnect(): bool
    {
        $user = $_SESSION[KEY_USERCONNECT] ?? null;

        return isset($user);
    }

    public static function isRole(string $role): bool
    {
        if (!self::isConnect()) {
            return false;
        }
        $user = self::getData(KEY_USERCONNECT);
        if ($user instanceof Utilisateur) {
            return $user->getRole()?->getNom() === $role;
        }
        if (is_array($user) && isset($user['role']['nom'])) {
            return $user['role']['nom'] === $role;
        }
        return false;
    }

    public static function removeData(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function destroySession(): void
    {
        self::removeData(KEY_USERCONNECT);
    }

}
