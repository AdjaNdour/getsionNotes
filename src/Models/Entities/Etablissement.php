<?php

class Etablissement
{
    private ?int $id;
    private string $nomEtablissement;

    public function __construct(string $nomEtablissement,?int $id = null
    ) {
        $this->id = $id;
        $this->nomEtablissement = $nomEtablissement;
    }
}
