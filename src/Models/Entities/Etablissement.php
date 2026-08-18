<?php

class Etablissement
{
    private ?int $id;
    private string $nomEtablissement;

    public function __construct(
        string $nomEtablissement,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nomEtablissement = $nomEtablissement;
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNomEtablissement(): string
    {
        return $this->nomEtablissement;
    }

    public function setNomEtablissement(string $nomEtablissement): void
    {
        $this->nomEtablissement = $nomEtablissement;
    }
}
