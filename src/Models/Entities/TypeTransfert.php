<?php

class TypeTransfert
{
    private ?int $id;
    private string $nomType;

    
    public function __construct(string $nomType,?int $id = null
    ) {
        $this->id = $id;
        $this->nomType = $nomType;
    }

      public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNomType(): string
    {
        return $this->nomType;
    }

    public function setNomType(string $nomType): void
    {
        $this->nomType = $nomType;
    }
}

