<?php

class Utilisateur
{
    private ?int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private string $email;
    private ?string $password;

    private Role $role;
    private int $roleId;


    public function __construct(string $nom,string $prenom,string $telephone,string $email,int $roleId,?string $password = null,?int $id = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->roleId = $roleId;
        $this->password = $password;
    }
}