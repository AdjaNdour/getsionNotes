<?php

if (!defined('PATHBASE')) {
    define('PATHBASE', dirname(__DIR__));
}

require_once PATHBASE . '/vendor/autoload.php';

use App\Core\Router;
use App\Core\SessionManager;

class_alias(\App\Core\Helpers::class, 'Helpers');
class_alias(\App\Core\Debug::class, 'Debug');
class_alias(\App\Core\Request::class, 'Request');

SessionManager::sessionStart();

$router = new Router();
$router->run();

