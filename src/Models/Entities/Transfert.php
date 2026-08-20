<?php
require_once __DIR__ . "/Eleve.php";
require_once __DIR__ . "/Classe.php";
require_once __DIR__ . "/AnneeScolaire.php";
require_once __DIR__ . "/Utilisateur.php";
require_once __DIR__ . "/StatutTransfert.php";
require_once __DIR__ . "/Inscription.php";
class Transfert
{
    private int $id;
    private string $etablissementSortant;
    private string $etablissementEntrant;
    private Inscription $inscription;
    private StatutTransfert $statut;

    public function __construct(
        string $etablissementSortant,
        string $etablissementEntrant,
        Inscription $inscription,
        StatutTransfert $statut
    ) {
        $this->etablissementSortant = $etablissementSortant;
        $this->etablissementEntrant = $etablissementEntrant;
        $this->inscription = $inscription;
        $this->statut = $statut;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEtablissemententrant(): string
    {
        return $this->etablissementEntrant;
    }

    public function getEtablissementSortant(): string
    {
        return $this->etablissementSortant;
    }

    public function getInscription(): Inscription
    {
        return $this->inscription;
    }

    public function getStatut(): StatutTransfert
    {
        return $this->statut;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEtablissemententrant(string $etablissementEntrant): void
    {
        $this->etablissementEntrant = $etablissementEntrant;
    }

    public function setEtablissementSortant(string $etablissementSortant): void
    {
        $this->etablissementSortant = $etablissementSortant;
    }

    public function setStatut(StatutTransfert $statut): void
    {
        $this->statut = $statut;
    }

    public function setInscription(Inscription $inscription): void
    {
        $this->inscription = $inscription;
    }

  
}
