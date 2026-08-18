<?php
require_once dirname(__DIR__) . "/Entities/Inscription.php";
require_once dirname(__DIR__) . "/Entities/Classe.php";
require_once dirname(__DIR__) . "/Entities/Eleve.php";
require_once dirname(__DIR__) . "/Entities/Etablissement.php";
require_once dirname(__DIR__) . "/Entities/AnneScolaire.php";
require_once dirname(__DIR__) . "/Entities/Statut.php";

class InscriptionRepository
{


    public static function selectInscriptionWithEleve()
    {
        $pdo = Database::connexionDB();

        $sql = "SELECT i.* , e.* ,c.*,et.nom_etablissement,s.nom_statut
                from inscriptions i
                inner join classes c on i.classe_id = c.id 
                inner join statuts s on i.statut_id = s.id 
                inner join etablissements et on i.etablissement_id = et.id 
                inner join eleves e on i.eleve_id = e.id
                inner join anneescolaires a on i.annee_id = a.id
                where a.actif=1";

        $tableauInscription = Database::query($pdo, $sql, false);
        $InscriptionsObject = [];

        if (empty($tableauInscription)) return $InscriptionsObject;

        foreach ($tableauInscription as $Inscription) {
            $InscriptionsObject[] = self::toObject($Inscription);
        }
        return $InscriptionsObject;
    }

    private static function toObject(array $data): Inscription
    {
        return new Inscription(
            new AnneeScolaire($data["nom_etablissement"]),
            new Eleve($data["nom"], $data["prenom"], $data["matricule"], $data["nom_complet_responsable"],$data["telephone_responsable"]),
            new Classe($data["nom_classe"]),
            new Etablissement($data["nom_etablissement"]),
            new Statut($data["nom_statut"]),
        );
    }
}
