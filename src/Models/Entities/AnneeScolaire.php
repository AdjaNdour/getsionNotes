<?php

namespace App\Models\Entities;

use stdClass;

class AnneeScolaire
{
    private int $id;
    private string $annee;
    private int $estActif;

    public function __construct(string $annee, int $estActif = 0, ?int $id = null)
    {
        $this->annee = $annee;
        $this->estActif = $estActif;
        if ($id !== null) {
            $this->id = $id;
        }
    }

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function getAnnee(): string
    {
        return $this->annee;
    }

    public function getEstActif(): int
    {
        return $this->estActif;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setAnnee(string $annee): void
    {
        $this->annee = $annee;
    }

    public function setEstActif(int $estActif): void
    {
        $this->estActif = $estActif;
    }

    public static function toEntity(stdClass $obj): AnneeScolaire
    {
        return new AnneeScolaire(
            annee: (string)($obj->annee_scolaire ?? $obj->annee ?? ''),
            estActif: (int)($obj->actif ?? $obj->est_actif ?? 0),
            id: (int)($obj->annee_id ?? $obj->id ?? 0)
        );
    }
}
