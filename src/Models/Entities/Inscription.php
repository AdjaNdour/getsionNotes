<?php

class Inscription
{
    private ?int $id;
    
    private ?int $statutId;
    private Statut $statut;

    private int $anneeScolaireId;
    private AnneeScolaire $anneeScolaire;

    private int $eleveId;
    private Eleve $eleve;

    private int $classeId;
    private Classe $classe;


    private int $etablissementId;
    private Etablissement $etablissement;

    public function __construct(int $anneeScolaireId,int $eleveId,int $classeId,int $etablissementId,int $statutId,?int $id = null
    ) {
        $this->id = $id;
        $this->anneeScolaireId = $anneeScolaireId;
        $this->eleveId = $eleveId;
        $this->classeId = $classeId;
        $this->etablissementId = $etablissementId;
        $this->statutId = $statutId;
    }
}
