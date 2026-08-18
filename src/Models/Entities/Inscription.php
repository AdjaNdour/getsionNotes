<?php

class Inscription
{
    private ?int $id;

    private Statut $statut;
    private AnneeScolaire $anneeScolaire;
    private Eleve $eleve;
    private Classe $classe;
    private Etablissement $etablissement;

    public function __construct(
        ?AnneeScolaire $anneeScolaire,
        Eleve $eleve,
        Classe $classe,
        Etablissement $etablissement,
        Statut $statut,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->anneeScolaire = $anneeScolaire;
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->etablissement = $etablissement;
        $this->statut = $statut;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getStatut(): Statut
    {
        return $this->statut;
    }

    public function setStatut(Statut $statut): void
    {
        $this->statut = $statut;
    }

    public function getEleve(): Eleve
    {
        return $this->eleve;
    }

    public function setEleve(Eleve $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function getAnneeScolaire(): AnneeScolaire
    {
        return $this->anneeScolaire;
    }

    public function setAnneeScolaire(AnneeScolaire $anneeScolaire): void
    {
        $this->anneeScolaire = $anneeScolaire;
    }
    public function getClasse(): Classe
    {
        return $this->classe;
    }

    public function setClasse(Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function getEtablissement(): Etablissement
    {
        return $this->etablissement;
    }

    public function setEtablissement(Etablissement $etablissement): void
    {
        $this->etablissement = $etablissement;
    }
}
