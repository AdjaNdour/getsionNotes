<?php

namespace App\Core;

use App\Models\Entities\Utilisateur;

class Helpers
{

    private function __construct() {}

    public static function asset(string $path): void
    {
        echo WEB_ROUTE . "/assets/css/" . ltrim($path, '/');
    }

    public static function showProfil(): void
    {
        $userConnect = SessionManager::getData(KEY_USERCONNECT);
        if ($userConnect instanceof Utilisateur) {
            echo $userConnect->getNomComplet();
        } elseif (is_array($userConnect)) {
            echo ($userConnect["prenom"] ?? "") . " " . ($userConnect["nom"] ?? "");
        }
    }

    public static function showUrlProfilPhoto(): void
    {
        $userConnect = SessionManager::getData(KEY_USERCONNECT);
        if (is_array($userConnect)) {
            echo $userConnect["photo"] ?? "";
        }
    }

    public static function pathUrl(string $uri = ""): void
    {
        $cleanUri = ltrim($uri, '/');
        echo WEB_ROUTE . ($cleanUri !== '' ? '/' . $cleanUri : '');
    }
}
