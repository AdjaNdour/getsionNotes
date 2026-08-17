<?php

class Role
{
    private ?int $id;
    private string $nomRole;

    public function __construct(string $nomRole,?int $id = null
    ) {
        $this->id = $id;
        $this->nomRole = $nomRole;
    }
}
