<?php

class Eleve
{
    private ?int $id;
    private string $nom;
    private string $prenom;
    private string $matricule;
    private string $nomCompletResponsable;
    private string $telephoneResponsable;

    public function __construct(string $nom,string $prenom,string $matricule,string $nomCompletResponsable,string $telephoneResponsable,?int $id = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->nomCompletResponsable = $nomCompletResponsable;
        $this->telephoneResponsable = $telephoneResponsable;
    }
}