<?php
require_once __DIR__ . "/Niveau.php";
require_once __DIR__ . "/Classe.php";
require_once __DIR__ . "/Etablissement.php";

class NiveauClasse
{
    private int $id;
    private Niveau $niveau;
    private Classe $classe;
    private ?Etablissement $etablissement;
    private string $nom;

    public function __construct(Niveau $niveau, Classe $classe, ?Etablissement $etablissement = null, string $nom = "", ?int $id = null)
    {
        $this->niveau = $niveau;
        $this->classe = $classe;
        $this->etablissement = $etablissement;
        $this->nom = !empty($nom) ? $nom : trim($niveau->getNom() . " " . $classe->getNom());
        if ($id !== null) {
            $this->id = $id;
        }
    }

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function getNiveau(): Niveau
    {
        return $this->niveau;
    }

    public function getClasse(): Classe
    {
        return $this->classe;
    }

    public function getEtablissement(): ?Etablissement
    {
        return $this->etablissement;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNiveau(Niveau $niveau): void
    {
        $this->niveau = $niveau;
    }

    public function setClasse(Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function setEtablissement(?Etablissement $etablissement): void
    {
        $this->etablissement = $etablissement;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public static function toEntity(stdClass $obj): self
    {

        return new self(
            niveau: Niveau::toEntity($obj),
            classe: Classe::toEntity($obj),
            etablissement: $obj->nom_etablissement ? Etablissement::toEntity($obj) : null,
            nom: (string)($obj->niveau_classe),
            id: (int)($obj->id_niveau_classe )
        );
    }
}
