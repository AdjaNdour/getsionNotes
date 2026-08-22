<?php

namespace App\Models\Entities;

use stdClass;

class Responsable
{
    private int $id;
    private string $nomComplet;
    private string $telephone;
    private ?string $email;
    private ?string $adresse;

    public function __construct(
        string $nomComplet,
        string $telephone,
        ?string $email = null,
        ?string $adresse = null,
        ?int $id = null
    ) {
        $this->nomComplet = $nomComplet;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->adresse = $adresse;
        if ($id !== null) {
            $this->id = $id;
        }
    }

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function getNomComplet(): string
    {
        return $this->nomComplet;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomComplet(string $nomComplet): void
    {
        $this->nomComplet = $nomComplet;
    }

    public function setTelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function setAdresse(?string $adresse): void
    {
        $this->adresse = $adresse;
    }

    public static function toEntity(stdClass $obj): self
    {
        $nomComplet = (string)($obj->nom_responsable ?? $obj->nom_complet_responsable ?? $obj->nom_complet ?? trim(($obj->prenom_responsable ?? '') . ' ' . ($obj->nom_responsable_famille ?? '')));
        if (empty($nomComplet) && isset($obj->prenom_responsable)) {
            $nomComplet = trim((string)$obj->prenom_responsable);
        }

        return new self(
            nomComplet: $nomComplet,
            telephone: (string)($obj->telephone_responsable ?? $obj->telephone ?? ''),
            email: $obj->email_responsable ?? $obj->email ?? null,
            adresse: $obj->adresse_responsable ?? $obj->adresse ?? null,
            id: (int)($obj->responsable_id ?? $obj->id ?? 0)
        );
    }
}
