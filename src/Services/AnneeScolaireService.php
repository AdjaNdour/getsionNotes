<?php
require_once PATHBASE . "/src/Models/Repositories/AnneeScolaireRepository.php";

class AnneeScolaireService
{
    public static function getAllYear()
    {
        return AnneeScolaireRepository::getAll();
    }

    public static function getActiveYear()
    {
        return AnneeScolaireRepository::getActive();
    }
}
