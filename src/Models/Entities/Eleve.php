<?php

namespace App\Models\Entities;

use DateTime;
use stdClass;

class Eleve
{
    private int $id;
    private string $prenom;
    private string $nom;
    private string $sexe;
    private DateTime $dateNaissance;
    private ?string $lieuNaissance;
    private string $matricule;
    private ?string $photoIdentite;
    private ?string $extraitNaissance;
    private ?string $certificatNaissance;
    private array $bulletins;
    private Responsable $responsable;

    public function __construct(string $nomComplet,string $matricule,Responsable $responsable,DateTime $dateNaissance,string $prenom = "",string $nom = "",string $sexe = "M",
        ?string $lieuNaissance = null,?string $photoIdentite = null,?string $extraitNaissance = null,?string $certificatNaissance = null,array $bulletins = [],?int $id = null
    ) {
        $this->matricule = $matricule;
        $this->responsable = $responsable;
        $this->dateNaissance = $dateNaissance;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->sexe = $sexe;
        $this->lieuNaissance = $lieuNaissance;
        $this->photoIdentite = $photoIdentite;
        $this->extraitNaissance = $extraitNaissance;
        $this->certificatNaissance = $certificatNaissance;
        $this->bulletins = $bulletins;
        if ($id !== null) {
            $this->id = $id;
        }
    }

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

 
    public function getSexe(): string
    {
        return $this->sexe;
    }

    public function getDateNaissance(): DateTime
    {
        return $this->dateNaissance;
    }

    public function getLieuNaissance(): ?string
    {
        return $this->lieuNaissance;
    }

    public function getMatricule(): string
    {
        return $this->matricule;
    }

    public function getPhotoIdentite(): ?string
    {
        return $this->photoIdentite;
    }

    public function getExtraitNaissance(): ?string
    {
        return $this->extraitNaissance;
    }

    public function getCertificatNaissance(): ?string
    {
        return $this->certificatNaissance;
    }

    public function getBulletins(): array
    {
        return $this->bulletins;
    }

    public function getResponsable(): Responsable
    {
        return $this->responsable;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setSexe(string $sexe): void
    {
        $this->sexe = $sexe;
    }

    public function setDateNaissance(DateTime $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    }

    public function setLieuNaissance(?string $lieuNaissance): void
    {
        $this->lieuNaissance = $lieuNaissance;
    }

    public function setMatricule(string $matricule): void
    {
        $this->matricule = $matricule;
    }

    public function setPhotoIdentite(?string $photoIdentite): void
    {
        $this->photoIdentite = $photoIdentite;
    }

    public function setExtraitNaissance(?string $extraitNaissance): void
    {
        $this->extraitNaissance = $extraitNaissance;
    }

    public function setCertificatNaissance(?string $certificatNaissance): void
    {
        $this->certificatNaissance = $certificatNaissance;
    }

    public function setBulletins(array $bulletins): void
    {
        $this->bulletins = $bulletins;
    }

    public function setResponsable(Responsable $responsable): void
    {
        $this->responsable = $responsable;
    }

    public static function toEntity(stdClass $obj): self
    {
        $dateNaissance = !empty($obj->date_naissance) ? new DateTime($obj->date_naissance) : new DateTime();
     

        $bulletins = [];
        if (!empty($obj->bulletins)) {
            if (is_array($obj->bulletins)) {
                $bulletins = $obj->bulletins;
            } elseif (is_string($obj->bulletins)) {
                $raw = trim($obj->bulletins, '{}');
                $bulletins = !empty($raw) ? explode(',', $raw) : [];
            }
        }

        return new self(
            nomComplet: (string)($obj->nom_eleve ),
            matricule: (string)($obj->mat_eleve ?? $obj->matricule ?? ''),
            responsable: Responsable::toEntity($obj),
            dateNaissance: $dateNaissance,
            prenom: (string)($obj->prenom_eleve ),
            nom: (string)($obj->nom_eleve_famille ),
            sexe: (string)($obj->sexe),
            lieuNaissance: $obj->lieu_naissance,
            photoIdentite: $obj->photo_identite,
            extraitNaissance: $obj->extrait_naissance,
            certificatNaissance: $obj->certificat_naissance,
            bulletins: $bulletins,
            id: (int)($obj->eleve_id )
        );
    }
}
