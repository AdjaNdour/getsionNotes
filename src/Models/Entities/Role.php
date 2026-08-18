<?php

class Role
{
    private ?int $id;
    private string $nomRole;

    public function __construct(
        string $nomRole,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nomRole = $nomRole;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNomRole(): string
    {
        return $this->nomRole;
    }

    public function setNomRole(string $nomRole): void
    {
        $this->nomRole = $nomRole;
    }
}
