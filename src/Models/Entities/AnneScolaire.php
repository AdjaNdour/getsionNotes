<?php

class AnneeScolaire
{
    private ?int $id;
    private string $nom;
    private ?string $date;
    private int $actif;

    public function __construct(
        string $nom,
        ?string $date = null,
        int $actif = 0,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->date = $date;
        $this->actif = $actif;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getDate(): ?string
    {
        return $this->date;
    }

    public function setDate(?string $date): void
    {
        $this->date = $date;
    }

    public function getActif(): int
    {
        return $this->actif;
    }

    public function setActif(int $actif): void
    {
        $this->actif = $actif;
    }
}
