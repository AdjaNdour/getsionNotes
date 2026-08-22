<?php

namespace App\Core;

use App\Controllers\AuthController;
use App\Controllers\InscriptionController;

class Router
{
    private array $routes = [];

    public function __construct()
    {
        if (!defined("WEB_ROUTE")) {
            $protocole = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
            if ($scriptDir === '/' || $scriptDir === '.') {
                $scriptDir = '';
            }
            define("WEB_ROUTE", $protocole . '://' . $host . $scriptDir);
        }

        $this->routes = [
            '/' => [
                'controller' => 'AuthController',
                'className' => 'AuthController',
                'action' => 'login',
            ],
            '/inscription' => [
                'controller' => 'InscriptionController',
                'className' => 'InscriptionController',
                'action' => 'showList',
            ],
            '/inscription/form' => [
                'controller' => 'InscriptionController',
                'className' => 'InscriptionController',
                'action' => 'inscription',
            ],
            '/logout' => [
                'controller' => 'AuthController',
                'className' => 'AuthController',
                'action' => 'logout',
            ]
        ];
    }

    public function run(): void
    {
        $rawUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($scriptDir === '/' || $scriptDir === '.') {
            $scriptDir = '';
        }

        $uri = $rawUri;
        if ($scriptDir !== '' && str_starts_with($uri, $scriptDir)) {
            $uri = substr($uri, strlen($scriptDir));
        }

        if (str_starts_with($uri, '/index.php')) {
            $uri = substr($uri, strlen('/index.php'));
        }

        if ($uri === '' || $uri === false) {
            $uri = '/';
        }

        if ($uri !== '/' && str_ends_with($uri, '/')) {
            $uri = rtrim($uri, '/');
        }

        if (!isset($this->routes[$uri])) {
            http_response_code(404);
            echo "Page introuvable";
            exit;
        }

        $controllerFile = $this->routes[$uri]['controller'];
        $className = $this->routes[$uri]['className'] ?? $controllerFile;
        $action = $this->routes[$uri]['action'];

        if (!class_exists($className)) {
            $namespacedClass = "App\\Controllers\\" . $className;
            if (class_exists($namespacedClass)) {
                $className = $namespacedClass;
            }
        }

        if (class_exists($className)) {
            $controllerInstance = new $className();
            if (method_exists($controllerInstance, $action)) {
                $controllerInstance->$action();
                return;
            }
        }
        if (function_exists($action)) {
            $action();
            return;
        }

        http_response_code(404);
        echo "Not found";
    }
}
