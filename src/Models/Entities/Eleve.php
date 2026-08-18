<?php

class Eleve
{
    private ?int $id;
    private string $nom;
    private string $prenom;
    private string $matricule;
    private string $nomCompletResponsable;
    private string $telephoneResponsable;

    public function __construct(
        string $nom,
        string $prenom,
        string $matricule,
        string $nomCompletResponsable,
        string $telephoneResponsable,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->nomCompletResponsable = $nomCompletResponsable;
        $this->telephoneResponsable = $telephoneResponsable;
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

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getMatricule(): string
    {
        return $this->matricule;
    }

    public function setMatricule(string $matricule): void
    {
        $this->matricule = $matricule;
    }

    public function getNomCompletResponsable(): string
    {
        return $this->nomCompletResponsable;
    }

    public function setNomCompletResponsable(string $nomCompletResponsable): void
    {
        $this->nomCompletResponsable = $nomCompletResponsable;
    }

    public function getTelephoneResponsable(): string
    {
        return $this->telephoneResponsable;
    }

    public function setTelephoneResponsable(string $telephoneResponsable): void
    {
        $this->telephoneResponsable = $telephoneResponsable;
    }
}
