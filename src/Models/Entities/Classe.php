<?php


class Classe
{
    private ?int $id;
    private string $nomClasse;

    public function __construct(string $nomClasse,?int $id = null
    ) {
        $this->id = $id;
        $this->nomClasse = $nomClasse;
    }
}
