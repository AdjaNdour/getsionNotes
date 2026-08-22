<?php

namespace App\Services;

use App\Models\DTO\FilteredModel;
use App\Models\DTO\PaginationModel;
use App\Models\DTO\InscriptionDTO;
use App\Models\Repositories\InscriptionRepository;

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
