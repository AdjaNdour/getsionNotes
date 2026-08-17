<?php

class Statut
{
    private ?int $id;
    private string $nomStatut;

    public function __construct(string $nomStatut,?int $id = null
    ) {
        $this->id = $id;
        $this->nomStatut = $nomStatut;
    }
}
