<?php

namespace App\Models\Entities;

use stdClass;

class Etablissement
{
    private int $id;
    private string $nom;

    public function __construct(string $nom, ?int $id = null)
    {
        $this->nom = $nom;
        if ($id !== null) {
            $this->id = $id;
        }
    }

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public static function toEntity(stdClass $obj): Etablissement
    {
        return new Etablissement(
            nom: (string)($obj->nom_etablissement ),
            id: (int)($obj->etablissement_id )
        );
    }
}
