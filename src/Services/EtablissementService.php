<?php
require_once PATHBASE . "/src/Models/Repositories/EtablissementRepository.php";

class EtablissementService
{
    public static function getAll(): array
    {
        return EtablissementRepository::selectAll();
    }
}
