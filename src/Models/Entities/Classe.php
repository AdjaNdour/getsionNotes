<?php


class Classe
{
    private ?int $id;
    private string $nomClasse;

    public function __construct(
        string $nomClasse,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nomClasse = $nomClasse;
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNomClasse(): string
    {
        return $this->nomClasse;
    }

    public function setNomClasse(string $nomClasse): void
    {
        $this->nomClasse = $nomClasse;
    }
}
