<?php

namespace App\Models\Entities;

enum Bourse: string
{
    case AUCUNE = 'AUCUNE';
    case PARTIELLE = 'PARTIELLE';
    case TOTALE = 'TOTALE';
    case COMPLETE = 'COMPLETE';
}
