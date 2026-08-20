<?php
require_once __DIR__ . "/Eleve.php";
require_once __DIR__ . "/NiveauClasse.php";
require_once __DIR__ . "/Classe.php";
require_once __DIR__ . "/AnneeScolaire.php";
require_once __DIR__ . "/Utilisateur.php";
require_once __DIR__ . "/StatutInscription.php";
require_once __DIR__ . "/Bourse.php";

class Inscription
{
    private int $id;
    private Eleve $eleve;
    private NiveauClasse $niveauClasse;
    private AnneeScolaire $anneeScolaire;
    private Utilisateur $utilisateur;
    private Etablissement $etablissement;
    private StatutIncription $statut;
    private Bourse $bourse;
    private ?DateTime $dateInscription;

    public function __construct(Eleve $eleve,NiveauClasse $niveauClasse,AnneeScolaire $anneeScolaire,Utilisateur $utilisateur,Etablissement $etablissement,
                                StatutIncription $statut = StatutIncription::EN_ATTENTE,Bourse $bourse = Bourse::AUCUNE,?DateTime $dateInscription = null,?int $id = null
    ) {
        $this->eleve = $eleve;
        $this->niveauClasse = $niveauClasse;
        $this->anneeScolaire = $anneeScolaire;
        $this->utilisateur = $utilisateur;
        $this->statut = $statut;
        $this->bourse = $bourse;
        $this->etablissement = $etablissement;
        $this->dateInscription = $dateInscription;
        if ($id !== null) {
            $this->id = $id;
        }
    }

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function getEleve(): Eleve
    {
        return $this->eleve;
    }

    public function getNiveauClasse(): NiveauClasse
    {
        return $this->niveauClasse;
    }

    // Alias for compatibility
    public function getClasse(): NiveauClasse|Classe
    {
        return $this->niveauClasse;
    }

    public function getAnneeScolaire(): AnneeScolaire
    {
        return $this->anneeScolaire;
    }

    public function getUtilisateur(): Utilisateur
    {
        return $this->utilisateur;
    }

    public function getEtablissement(): Etablissement
    {
        return $this->etablissement;
    }

    public function getStatut(): StatutIncription
    {
        return $this->statut;
    }

    public function getBourse(): Bourse
    {
        return $this->bourse;
    }

    public function getDateInscription(): ?DateTime
    {
        return $this->dateInscription;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEleve(Eleve $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function setNiveauClasse(NiveauClasse $niveauClasse): void
    {
        $this->niveauClasse = $niveauClasse;
    }

    public function setAnneeScolaire(AnneeScolaire $anneeScolaire): void
    {
        $this->anneeScolaire = $anneeScolaire;
    }

    public function setUtilisateur(Utilisateur $utilisateur): void
    {
        $this->utilisateur = $utilisateur;
    }

    public function setEtablissement(Etablissement $etablissement): void
    {
        $this->etablissement = $etablissement;
    }

    public function setStatut(StatutIncription $statut): void
    {
        $this->statut = $statut;
    }

    public function setBourse(Bourse $bourse): void
    {
        $this->bourse = $bourse;
    }

    public static function toEntity(stdClass $obj): Inscription
    {
        $statutVal = $obj->statut_inscription ;
        $statut = StatutIncription::tryFrom($statutVal) ?? StatutIncription::EN_ATTENTE;

        $bourseVal = strtoupper($obj->bourse);
        $bourse = Bourse::tryFrom($bourseVal) ?? Bourse::AUCUNE;

        $dateInscription = $obj->date_inscription ? new DateTime($obj->date_inscription) : null;

        return new Inscription(
            eleve: Eleve::toEntity($obj),
            niveauClasse: NiveauClasse::toEntity($obj),
            anneeScolaire: AnneeScolaire::toEntity($obj),
            utilisateur: Utilisateur::toEntity($obj),
            etablissement: Etablissement::toEntity($obj),
            statut: $statut,
            bourse: $bourse,
            dateInscription: $dateInscription,
            id: (int)($obj->inscription_id)
        );
    }
}
