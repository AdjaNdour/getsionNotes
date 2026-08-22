<?php

namespace App\Models\Entities;

enum StatutInscription: string
{
    case EN_ATTENTE = "EN ATTENTE";
    case INSCRIT = "INSCRIT";
    case NON_AFFECTE = "NON AFFECTE";
}

class_alias(StatutInscription::class, 'App\\Models\\Entities\\StatutIncription');