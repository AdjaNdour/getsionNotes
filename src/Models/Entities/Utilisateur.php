<?php

namespace App\Models\Entities;

use stdClass;

class Utilisateur
{
    private int $id;
    private string $nomComplet;
    private string $login;
    private string $password;
    private Role $role;

    public function __construct(string $login, string $password, Role $role, string $nomComplet = "", ?int $id = null)
    {
        $this->nomComplet = $nomComplet;
        $this->login = $login;
        $this->password = $password;
        $this->role = $role;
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

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getPassword(): string
    {
        return $this->password;
    }


    public function getRole(): ?Role
    {
        return $this->role;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomComplet(string $nomComplet): void
    {
        $this->nomComplet = $nomComplet;
    }

    public function setLogin(string $login): void
    {
        $this->login = $login;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function setRole(Role $role): void
    {
        $this->role = $role;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            nomComplet: (string) ($obj->nom_complet ?? ''),
            login: (string) ($obj->login ?? ''),
            password: (string) ($obj->password ?? ''),
            role: Role::toEntity($obj),
            id: (int) ($obj->utilisateur_id ?? $obj->id ?? 0)
        );
    }
}
