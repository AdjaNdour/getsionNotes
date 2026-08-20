<?php
require_once PATHBASE . "/src/Models/Repositories/InscriptionRepository.php";

class InscriptionService
{
    public static function getAllInscriptionEleveFilterByClasse(FilteredModel $filtered, PaginationModel $pagination)
    {
        return InscriptionRepository::selectAllInscriptionsAndElevesFilterByClasse($filtered, $pagination);
    }

    public static function saveInscription(InscriptionDTO  $inscriptionDto): bool
    {
        return InscriptionRepository::createInscription($inscriptionDto);
    }

    public static function inscription(InscriptionDTO $inscriptionDto): bool
    {
        return InscriptionRepository::createInscription($inscriptionDto);
    }
}
