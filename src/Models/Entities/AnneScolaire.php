<?php

class AnneeScolaire
{
    private ?int $id;
    private string $nom;
    private ?string $date;
    private int $actif;

    public function __construct(string $nom,?string $date = null,int $actif = 0,?int $id = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->date = $date;
        $this->actif = $actif;
    }
}
