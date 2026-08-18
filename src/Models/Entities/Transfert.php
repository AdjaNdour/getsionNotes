<?php

class Transfert
{
    private ?int $id;
    private TypeTransfert $typeTransfert;
    private Utilisateur $utulisateur;
    private Inscription $inscription;

    public function __construct(
        Utilisateur $utulisateur,
        Inscription $inscription,
        TypeTransfert $typeTransfert,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->typeTransfert = $typeTransfert;
        $this->utulisateur = $utulisateur;
        $this->inscription = $inscription;
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getTypeTransfert(): TypeTransfert
    {
        return $this->typeTransfert;
    }

    public function setTypeTransfert(TypeTransfert $typeTransfert): void
    {
        $this->typeTransfert = $typeTransfert;
    }

    public function getUtulisateur(): Utilisateur
    {
        return $this->utulisateur;
    }

    public function setUtulisateur(Utilisateur $utulisateur): void
    {
        $this->utulisateur = $utulisateur;
    }

    public function getInscription(): Inscription
    {
        return $this->inscription;
    }

    public function setInscription(Inscription $inscription): void
    {
        $this->inscription = $inscription;
    }
}
