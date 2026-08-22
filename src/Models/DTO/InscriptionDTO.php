<?php

namespace App\Models\DTO;

class InscriptionDTO
{
    public string $prenomEleve;
    public string $nomEleve;
    public string $sexe;
    public string $dateNaissance;
    public string $lieuNaissance;

    public int $idClasse;
    public int $idNiveauClasse;
    public int $idEtablissement;
    public int $idAnnee;
    public int $idUtilisateur;

    public string $statutInscription;
    public string $bourse;

    public string $nomCompletResponsable;
    public string $telephoneResponsable;
    public ?string $emailResponsable;
    public ?string $adresseResponsable;

    public ?string $photoIdentite;
    public ?string $extraitNaissance;
    public ?string $certificatNaissance;
    public ?string $bulletin;

    public function __construct(
        string $prenomEleve,
        string $nomEleve,
        string $sexe,
        string $dateNaissance,
        ?string $lieuNaissance = null,
        int $idClasse = 0,
        int $idNiveauClasse = 0,
        int $idEtablissement = 0,
        int $idAnnee = 2,
        int $idUtilisateur = 1,
        string $statutInscription = 'INSCRIT',
        string $bourse = 'AUCUNE',
        string $nomCompletResponsable = '',
        string $telephoneResponsable = '',
        ?string $emailResponsable = null,
        ?string $adresseResponsable = null,
        ?string $photoIdentite = null,
        ?string $extraitNaissance = null,
        ?string $certificatNaissance = null,
        ?string $bulletin = null
    ) {
        $this->prenomEleve = $prenomEleve;
        $this->nomEleve = $nomEleve;
        $this->sexe = $sexe;
        $this->dateNaissance = $dateNaissance;
        $this->lieuNaissance = $lieuNaissance;

        $this->idClasse = $idClasse;
        $this->idNiveauClasse = $idNiveauClasse;
        $this->idEtablissement = $idEtablissement;
        $this->idAnnee = $idAnnee;
        $this->idUtilisateur = $idUtilisateur;

        $this->statutInscription = $statutInscription;
        $this->bourse = $bourse;

        $this->nomCompletResponsable = $nomCompletResponsable;
        $this->telephoneResponsable = $telephoneResponsable;
        $this->emailResponsable = $emailResponsable;
        $this->adresseResponsable = $adresseResponsable;

        $this->photoIdentite = $photoIdentite;
        $this->extraitNaissance = $extraitNaissance;
        $this->certificatNaissance = $certificatNaissance;
        $this->bulletin = $bulletin;
    }
}