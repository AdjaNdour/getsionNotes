<?php

require_once dirname(__DIR__) . "/src/Models/Repositories/ClasseRepository.php";
require_once dirname(__DIR__) . "/src/Models/Repositories/InscriptionRepository.php";
require_once dirname(__DIR__) . "/src/Core/Debug.php";
require_once dirname(__DIR__) . "/src/Core/Database.php";

if (!defined("WEB_ROUTE")) {
    $protocole = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    define("WEB_ROUTE", $protocole . '://' . $host);
}


// Debug::dd(ClasseRepository::SelectAllClasse());
Debug::dd(InscriptionRepository::selectInscriptionWithEleve());
