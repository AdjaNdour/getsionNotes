<?php

namespace App\Models\Repositories;

use Exception;
use Throwable;
use App\Core\Database;
use App\Models\DTO\FilteredModel;
use App\Models\DTO\PaginationModel;
use App\Models\DTO\InscriptionDTO;
use App\Models\Entities\Inscription;

class InscriptionRepository
{
    public static function selectAllInscriptionsAndElevesFilterByClasse(FilteredModel $filtered, PaginationModel $pagination): array
    {
        $idClasse = (int)($filtered->getFilter('classe') ?? 0);
        $statut = $filtered->getFilter('statut') ?? null;
        $search = $filtered->getFilter('search') ?? null;
        $idAnnee = (int)($filtered->getFilter('annee') ?? 2);

        $limit = $pagination->getLimit();
        $offset = $pagination->getOffset();

        $where = ["i.id_annee = :id_annee"];
        $params = [':id_annee' => $idAnnee];

        if ($idClasse > 0) {
            $where[] = "(nc.id = :id_classe OR nc.id_niveau = :id_classe OR nc.id_classe = :id_classe)";
            $params[':id_classe'] = $idClasse;
        }

        if (!empty($statut) && $statut !== "0") {
            $where[] = "i.statut_inscription = :statut";
            $params[':statut'] = $statut;
        }

        if (!empty($search)) {
            $where[] = "(e.nom_complet ILIKE :search OR e.matricule ILIKE :search OR r.nom_complet ILIKE :search OR r.nom ILIKE :search OR r.prenom ILIKE :search OR r.telephone ILIKE :search)";
            $params[':search'] = "%$search%";
        }

        $whereClause = implode(" AND ", $where);

        $sqlCount = "SELECT COUNT(*) AS total
                     FROM inscriptions i
                     INNER JOIN eleves e ON e.id = i.id_eleve
                     INNER JOIN responsables r ON r.id = e.id_responsable
                     INNER JOIN niveauClasses nc ON nc.id = i.id_niveau_classe
                     INNER JOIN niveaux n ON n.id = nc.id_niveau
                     INNER JOIN classes c ON c.id = nc.id_classe
                     INNER JOIN etablissements et ON et.id = i.id_etablissement
                     INNER JOIN anneescolaires an ON an.id = i.id_annee
                     INNER JOIN utilisateurs u ON u.id = i.id_utilisateur
                     INNER JOIN roles ro ON ro.id = u.role_id
                     WHERE $whereClause";

        $countResult = Database::executeQuery($sqlCount, $params, true);
        $totalElements = (int)($countResult->total ?? 0);
        $pagination->setTotalElements($totalElements);

        $sql = "SELECT 
                    i.id AS inscription_id, e.id AS eleve_id, e.prenom AS prenom_eleve, e.nom AS nom_eleve_famille, e.nom_complet AS nom_eleve, e.matricule, e.matricule AS mat_eleve,
                    e.sexe,e.date_naissance,e.lieu_naissance,e.photo_identite,e.extrait_naissance,e.certificat_naissance,e.bulletins,
                    r.id AS responsable_id,
                    COALESCE(r.nom_complet, TRIM(CONCAT(r.prenom, ' ', r.nom))) AS nom_responsable,
                    r.nom_complet AS nom_complet_responsable,r.telephone AS telephone_responsable,r.email AS email_responsable,r.adresse AS adresse_responsable,
                    n.id AS id_niveau,n.nom AS nom_niveau,
                    c.id AS id_classe,c.nom AS nom_classe,
                    nc.id AS id_niveau_classe,nc.nom AS niveau_classe,
                    et.id AS etablissement_id,et.id AS id_etablissement,et.nom AS nom_etablissement,
                    an.id AS annee_id, an.annee AS annee_scolaire, an.annee, an.actif AS est_actif, an.actif,
                    i.bourse, i.statut_inscription, i.date_inscription,
                    u.id AS utilisateur_id, u.id AS id, u.nom_complet AS nom_utilisateur, u.nom_complet, u.login, u.password,
                    ro.id AS role_id,ro.nom AS nom_role
                FROM inscriptions i
                INNER JOIN eleves e ON e.id = i.id_eleve
                INNER JOIN responsables r ON r.id = e.id_responsable
                INNER JOIN niveauClasses nc ON nc.id = i.id_niveau_classe
                INNER JOIN niveaux n ON n.id = nc.id_niveau
                INNER JOIN classes c ON c.id = nc.id_classe
                INNER JOIN etablissements et ON et.id = i.id_etablissement
                INNER JOIN anneescolaires an ON an.id = i.id_annee
                INNER JOIN utilisateurs u ON u.id = i.id_utilisateur
                INNER JOIN roles ro ON ro.id = u.role_id
                WHERE $whereClause
                ORDER BY i.id DESC
                LIMIT $limit OFFSET $offset";

        $results = Database::executeQuery($sql, $params, false);

        $inscriptions = [];
        if (!empty($results) && is_array($results)) {
            foreach ($results as $obj) {
                $inscriptions[] = Inscription::toEntity($obj);
            }
        }

        return $inscriptions;
    }


    public static function createInscription(InscriptionDTO $inscription): bool
    {
        $pdo = Database::getInstance();
        try {
            $pdo->beginTransaction();

            $sqlResp = "SELECT id FROM responsables WHERE telephone = :telephone LIMIT 1";
            $resp = Database::executeQuery($sqlResp, ['telephone' => trim($inscription->telephoneResponsable)], true);

            if ($resp) {
                $idResponsable = (int)$resp->id;
                $sqlUpdateResp = "UPDATE responsables SET nom_complet = COALESCE(NULLIF(:nom_complet, ''), nom_complet),
                                                            email = COALESCE(NULLIF(:email, ''), email), 
                                                            adresse = COALESCE(NULLIF(:adresse, ''), adresse) WHERE id = :id";

                Database::executeUpdate($sqlUpdateResp, [
                    'nom_complet' => trim($inscription->nomCompletResponsable),
                    'email' => !empty($inscription->emailResponsable) ? $inscription->emailResponsable : null,
                    'adresse' => !empty($inscription->adresseResponsable) ? $inscription->adresseResponsable : null,
                    'id' => $idResponsable
                ]);
            } else {
                $sqlInsertResp = "INSERT INTO responsables (nom_complet, telephone, email, adresse) VALUES (:nom_complet, :telephone, :email, :adresse) RETURNING id";
                $resResp = Database::executeQuery($sqlInsertResp, [
                    'nom_complet' => trim($inscription->nomCompletResponsable),
                    'telephone' => trim($inscription->telephoneResponsable),
                    'email' => !empty($inscription->emailResponsable) ? $inscription->emailResponsable : null,
                    'adresse' => !empty($inscription->adresseResponsable) ? $inscription->adresseResponsable : null
                ], true);
                $idResponsable = (int)($resResp->id ?? 0);
            }

            if ($idResponsable <= 0) {
                throw new Exception("erreur de cration du responsable.");
            }

            $id = Database::getLastId("eleves") + 1;
            $matricule = "MAT" . str_pad((string)$id, 3, "0", STR_PAD_LEFT);

            while (Database::executeQuery("SELECT id FROM eleves WHERE matricule = :mat", ['mat' => $matricule], true)) {
                $id++;
                $matricule = "MAT" . str_pad((string)$id, 3, "0", STR_PAD_LEFT);
            }

            $photoIdentite = !empty($inscription->photoIdentite) ? $inscription->photoIdentite : null;
            $extraitNaissance = !empty($inscription->extraitNaissance) ? $inscription->extraitNaissance : null;
            $certificatNaissance = !empty($inscription->certificatNaissance) ? $inscription->certificatNaissance : null;
            
            $bulletinsSql = "{}";
            if (!empty($inscription->bulletin)) {
                $lesBulletins = is_array($inscription->bulletin) ? $inscription->bulletin : explode(',', $inscription->bulletin);
                $escaped = array_map(function($b) {
                    return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], trim($b)) . '"';
                }, array_filter($lesBulletins));
                if (!empty($escaped)) {
                    $bulletinsSql = "{" . implode(',', $escaped) . "}";
                }
            }

            $sexe = $inscription->sexe;
            $nomComplet = trim($inscription->prenomEleve . ' ' . $inscription->nomEleve);

            $sqlEleve = "INSERT INTO eleves 
            (prenom, nom, nom_complet, sexe, date_naissance, lieu_naissance, matricule, photo_identite, extrait_naissance, certificat_naissance, bulletins, id_responsable) VALUES (:prenom, :nom, :nom_complet, :sexe, :date_naissance, :lieu_naissance, :matricule, :photo_identite, :extrait_naissance, :certificat_naissance, :bulletins, :id_responsable) RETURNING id";

            $resEleve = Database::executeQuery($sqlEleve, [
                'prenom' => trim($inscription->prenomEleve),
                'nom' => trim($inscription->nomEleve),
                'nom_complet' => $nomComplet,
                'sexe' => $sexe,
                'date_naissance' => $inscription->dateNaissance,
                'lieu_naissance' => !empty($inscription->lieuNaissance) ? $inscription->lieuNaissance : null,
                'matricule' => $matricule,
                'photo_identite' => $photoIdentite,
                'extrait_naissance' => $extraitNaissance,
                'certificat_naissance' => $certificatNaissance,
                'bulletins' => $bulletinsSql,
                'id_responsable' => $idResponsable
            ]);

            $idEleve = (int)($resEleve->id ?? 0);

            if ($idEleve <= 0) {
                throw new Exception("Impossible de créer l'élève.");
            }

            $sqlInscription = "INSERT INTO inscriptions 
            (id_eleve, id_etablissement, id_niveau_classe, id_annee, id_utilisateur, bourse, statut_inscription) 
            VALUES (:id_eleve, :id_etablissement, :id_niveau_classe, :id_annee, :id_utilisateur, :bourse, :statut_inscription) RETURNING id";

            $resInscription = Database::executeQuery($sqlInscription, [
                'id_eleve' => $idEleve,
                'id_etablissement' => $inscription->idEtablissement,
                'id_niveau_classe' => $inscription->idNiveauClasse,
                'id_annee' => $inscription->idAnnee,
                'id_utilisateur' => $inscription->idUtilisateur,
                'bourse' =>  strtoupper(trim($inscription->bourse)),
                'statut_inscription' => strtoupper(trim($inscription->statutInscription))
            ]);

            if (!$resInscription) {
                throw new Exception("Impossible de créer l'inscription.");
            }

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return false;
        }
    }

 
}
