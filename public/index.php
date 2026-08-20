<?php
if (!defined('PATHBASE')) {
    define('PATHBASE', dirname(__DIR__));
}

spl_autoload_register(function ($class) {
    $directories = [
        PATHBASE . "/src/Core/$class.php",
        PATHBASE . "/src/Models/Entities/$class.php",
        PATHBASE . "/src/Models/Repositories/$class.php",
        PATHBASE . "/src/Models/DTO/$class.php",
        PATHBASE . "/src/Services/$class.php",
        PATHBASE . "/src/Controllers/$class.php",
    ];

    foreach ($directories as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once PATHBASE . "/src/Models/Entities/Role.php";
require_once PATHBASE . "/src/Models/Entities/Utilisateur.php";

require_once PATHBASE . "/src/Core/SessionManager.php";
SessionManager::sessionStart();

require_once PATHBASE . "/src/Core/Helpers.php";
require_once PATHBASE . "/src/Core/Debug.php";
require_once PATHBASE . "/src/Core/Database.php";
require_once PATHBASE . "/src/Core/Router.php";

$router = new Router();
$router->run();
