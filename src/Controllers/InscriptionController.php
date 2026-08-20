<?php

require_once PATHBASE . "/src/Core/Controller.php";
require_once PATHBASE . "/src/Core/Validator.php";
require_once PATHBASE . "/src/Services/InscriptionService.php";
require_once PATHBASE . "/src/Services/ClasseService.php";
require_once PATHBASE . "/src/Services/NiveauService.php";
require_once PATHBASE . "/src/Services/NiveauClasseService.php";
require_once PATHBASE . "/src/Services/AnneeScolaireService.php";
require_once PATHBASE . "/src/Services/EtablissementService.php";
require_once PATHBASE . "/src/Models/DTO/PaginationModel.php";
require_once PATHBASE . "/src/Models/DTO/FilteredModel.php";
require_once PATHBASE . "/src/Models/Entities/StatutInscription.php";
require_once PATHBASE . "/src/Models/Entities/Bourse.php";

class InscriptionController
{
    public function showList(): void
    {
        if (!SessionManager::isConnect()) {
            Controller::redirectToRoute("");
            return;
        }

        $idClasse = (int)($_GET['classe'] ?? 0);
        $statut = $_GET['statut'] ?? null;
        $search = $_GET['search'] ?? null;
        $page = (int)($_GET['page'] ?? 1);

        $filteredTableau = new FilteredModel();
        $filteredTableau->setFilter('classe', $idClasse);

        if (!empty($statut) && $statut !== "0") {
            $filteredTableau->setFilter('statut', $statut);
        }
        if (!empty($search)) {
            $filteredTableau->setFilter('search', trim($search));
        }

        $anneeActive = AnneeScolaireService::getActiveYear();
        $idAnnee = $anneeActive->getId();
        $filteredTableau->setFilter('annee', $idAnnee);

        $pagination = new PaginationModel($page > 0 ? $page : 1, 3);

        $inscriptions = InscriptionService::getAllInscriptionEleveFilterByClasse($filteredTableau, $pagination);
        $classes = ClasseService::getAllClasse();
        $statuts = StatutIncription::cases();

        Controller::renderViewLayout("inscriptions/liste", "base", [
            'inscriptions' => $inscriptions,
            'classes' => $classes,
            'statuts' => $statuts,
            'filteredTableau' => $filteredTableau,
            'pagination' => $pagination,
            'anneeActive' => $anneeActive
        ]);
    }




    public function inscription(): void
    {
        if (!SessionManager::isConnect()) {
            Controller::redirectToRoute("");
            return;
        }

        $anneeActive = AnneeScolaireService::getActiveYear();
        $classes = ClasseService::getAllClasse();
        $niveaux = NiveauService::getAll();
        $etablissements = EtablissementService::getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $sessionData = SessionManager::getData('inscription_data') ?? [];
            $action = $_POST['action'];

            if ($action === 'btnStep1') {

                $prenomEleve = trim($_POST['prenom_eleve']);
                $nomEleve = trim($_POST['nom_eleve']);
                $sexe = trim($_POST['sexe']);
                $dateNaissance = trim($_POST['date_naissance']);
                $lieuNaissance = trim($_POST['lieu_naissance']);

                $idEtablissement = ((int)$_POST['id_etablissement']) ?? '';
                $idNiveau = ((int)$_POST['id_niveau']) ?? '';
                $idClasse = ((int)$_POST['id_classe']) ?? '';

                $errors = [];

                Validator::required($prenomEleve, 'prenom_eleve', $errors, "Le prénom est obligatoire.");
                Validator::required($nomEleve, 'nom_eleve', $errors, "Le nom est obligatoire.");
                Validator::required($dateNaissance, 'date_naissance', $errors, "La date de naissance est obligatoire.");
                Validator::required($lieuNaissance, 'lieu_naissance', $errors, "le lieu de naissance est obligatoire.");
                Validator::required((string)$idNiveau, 'id_niveau', $errors, "Le niveau est obligatoire.");
                Validator::required((string)$idClasse, 'id_classe', $errors, "La classe est obligatoire.");
                Validator::required((string)$idEtablissement, 'id_etablissement', $errors, "L'établissement est obligatoire.");

                if (!empty($errors)) {
                    Controller::renderView('inscriptions/form/step1', [
                        'step' => 1,
                        'errors' => $errors,
                        'classes' => $classes,
                        'niveaux' => $niveaux,
                        'etablissements' => $etablissements,
                        'anneeActive' => $anneeActive,
                        'old' => array_merge($sessionData, $_POST)
                    ]);
                    return;
                }

                $sessionData['prenomEleve'] = $prenomEleve;
                $sessionData['nomEleve'] = $nomEleve;
                $sessionData['sexe'] = $sexe;
                $sessionData['dateNaissance'] = $dateNaissance;
                $sessionData['lieuNaissance'] = $lieuNaissance;
                $sessionData['idEtablissement'] = $idEtablissement;
                $sessionData['idNiveau'] = $idNiveau;
                $sessionData['idClasse'] = $idClasse;

                SessionManager::saveData('inscription_data', $sessionData);

                Controller::redirectToRoute("inscription/form?step=2");
                return;
            }

            if ($action === 'btnStep2') {

                $nomCompletResponsable = trim($_POST['nom_complet_responsable']);
                $telephoneResponsable = trim($_POST['telephone_responsable']);
                $emailResponsable = trim($_POST['email_responsable']);
                $adresseResponsable = trim($_POST['adresse_responsable']);
                $bourse = strtoupper(trim($_POST['bourse']));
                $errors = [];

                Validator::required($nomCompletResponsable, 'nom_complet_responsable', $errors, "Le nom complet du responsable est obligatoire.");
                Validator::required($telephoneResponsable, 'telephone_responsable', $errors, "Le numéro de téléphone est obligatoire.");
                Validator::required($bourse, 'bourse', $errors, "La bourse est obligatoire.");

                if (!empty($errors)) {
                    Controller::renderView('inscriptions/form/step2', [
                        'step' => 2,
                        'errors' => $errors,
                        'classes' => $classes,
                        'niveaux' => $niveaux,
                        'etablissements' => $etablissements,
                        'anneeActive' => $anneeActive,
                        'old' => array_merge($sessionData, $_POST)
                    ]);
                    return;
                }

                $sessionData['nomCompletResponsable'] = $nomCompletResponsable;
                $sessionData['telephoneResponsable'] = $telephoneResponsable;
                $sessionData['emailResponsable'] = $emailResponsable;
                $sessionData['adresseResponsable'] = $adresseResponsable;
                $sessionData['bourse'] = $bourse;

                SessionManager::saveData('inscription_data', $sessionData);

                Controller::redirectToRoute("inscription/form?step=3");
                return;
            }

            if ($action === 'btnStep3') {

                $photoFile = $_FILES['photo_identite'] ?? [];
                $uploadedPhoto = (!empty($photoFile['tmp_name']) && ($photoFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) 
                    ? UploadService::uploadFichier($photoFile, null, ['jpg', 'jpeg', 'png', 'webp']) 
                    : null;
                $photoIdentite = $uploadedPhoto ?? ($sessionData['photo_identite'] ?? $sessionData['photoIdentite'] ?? null);

                $extraitFile = $_FILES['extrait_naissance'] ?? [];
                $uploadedExtrait = (!empty($extraitFile['tmp_name']) && ($extraitFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) 
                    ? UploadService::uploadFichier($extraitFile, null, ['pdf', 'jpg', 'jpeg', 'png']) 
                    : null;
                $extraitNaissance = $uploadedExtrait ?? ($sessionData['extrait_naissance'] ?? $sessionData['extraitNaissance'] ?? null);

                $certificatFile = $_FILES['certificat_medical'] ?? $_FILES['certificat_naissance'] ?? [];
                $uploadedCertificat = (!empty($certificatFile['tmp_name']) && ($certificatFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) 
                    ? UploadService::uploadFichier($certificatFile, null, ['pdf', 'jpg', 'jpeg', 'png']) 
                    : null;
                $certificatNaissance = $uploadedCertificat ?? ($sessionData['certificat_medical'] ?? $sessionData['certificat_naissance'] ?? $sessionData['certificatNaissance'] ?? null);

                $bulletinFile = $_FILES['bulletin'] ?? [];
                $bulletinPaths = UploadService::uploadMultiple($bulletinFile, null, ['pdf', 'jpg', 'jpeg', 'png']);
                $bulletins = !empty($bulletinPaths) 
                    ? implode(',', $bulletinPaths) 
                    : ($sessionData['bulletins'] ?? $sessionData['bulletin'] ?? null);

                $sessionData['photoIdentite'] = $photoIdentite;
                $sessionData['photo_identite'] = $photoIdentite;
                $sessionData['extraitNaissance'] = $extraitNaissance;
                $sessionData['extrait_naissance'] = $extraitNaissance;
                $sessionData['certificatNaissance'] = $certificatNaissance;
                $sessionData['certificat_naissance'] = $certificatNaissance;
                $sessionData['certificat_medical'] = $certificatNaissance;
                $sessionData['bulletin'] = $bulletins;
                $sessionData['bulletins'] = $bulletins;

                SessionManager::saveData('inscription_data', $sessionData);
                Controller::redirectToRoute("inscription/form?step=4");
                return;
            }

            if ($action === 'btnStep4') {

                $userConnected = SessionManager::getData(KEY_USERCONNECT);

                $idUtilisateur = $userConnected ? (is_object($userConnected) && method_exists($userConnected, 'getId') ? $userConnected->getId() : (int)($userConnected->id ?? $userConnected['id'] ?? 1)) : 1;
                $idAnnee = (int)$anneeActive->getId();

                $dto = new InscriptionDTO(
                    prenomEleve: $sessionData['prenomEleve'],
                    nomEleve: $sessionData['nomEleve'],
                    sexe: $sessionData['sexe'],
                    dateNaissance: $sessionData['dateNaissance'],
                    lieuNaissance: $sessionData['lieuNaissance'],

                    idClasse: (int)$sessionData['idClasse'],
                    idNiveauClasse: (int)$sessionData['idClasse'],
                    idEtablissement: (int)$sessionData['idEtablissement'],

                    idAnnee: $idAnnee,
                    idUtilisateur: $idUtilisateur,

                    statutInscription: 'INSCRIT',
                    bourse: (string)$sessionData['bourse'],

                    nomCompletResponsable: $sessionData['nomCompletResponsable'],
                    telephoneResponsable: $sessionData['telephoneResponsable'],
                    emailResponsable: $sessionData['emailResponsable'] ?? '',
                    adresseResponsable: $sessionData['adresseResponsable'] ?? '',

                    photoIdentite: $sessionData['photoIdentite'] ?? $sessionData['photo_identite'] ?? null,
                    extraitNaissance: $sessionData['extraitNaissance'] ?? $sessionData['extrait_naissance'] ?? null,
                    certificatNaissance: $sessionData['certificatNaissance'] ?? $sessionData['certificat_naissance'] ?? $sessionData['certificat_medical'] ?? null,
                    bulletin: $sessionData['bulletin'] ?? $sessionData['bulletins'] ?? null
                );
                // Debug::dd($dto);

                $success = InscriptionService::saveInscription($dto);

                if ($success) {
                    SessionManager::removeData('inscription_data');

                    Controller::redirectToRoute("inscription");
                    return;
                } else {

                    $selectedClasseNom = '';
                    $selectedEtabNom = '';
                    if (!empty($sessionData['idClasse'])) {
                        foreach ($classes as $c) {
                            if ($c->getId() == $sessionData['idClasse']) {
                                $selectedClasseNom = $c->getNom();
                                break;
                            }
                        }
                    }
                    if (!empty($sessionData['idEtablissement'])) {
                        foreach ($etablissements as $et) {
                            if ($et->getId() == $sessionData['idEtablissement']) {
                                $selectedEtabNom = $et->getNom();
                                break;
                            }
                        }
                    }

                    Controller::renderView('inscriptions/form/step4', [
                        'step' => 4,
                        'error' => 'Une erreur est survenue lors de l\'enregistrement du dossier.',
                        'classes' => $classes,
                        'niveaux' => $niveaux,
                        'etablissements' => $etablissements,
                        'selectedClasseNom' => $selectedClasseNom,
                        'selectedEtabNom' => $selectedEtabNom,
                        'anneeActive' => $anneeActive,
                        'old' => $sessionData
                    ]);

                    return;
                }
            }
        }

        $step = (int)($_GET['step'] ?? 1);

        if ($step < 1 || $step > 4) {
            $step = 1;
        }

        $sessionData = SessionManager::getData('inscription_data') ?? [];

        if ($step > 1 && (empty($sessionData['prenomEleve']) || empty($sessionData['nomEleve']))) {
            Controller::redirectToRoute("inscription/form?step=1");
            return;
        }

        if ($step > 2 && empty($sessionData['nomCompletResponsable'])) {
            Controller::redirectToRoute("inscription/form?step=2");
            return;
        }

        $selectedClasseNom = '';
        $selectedEtabNom = '';
        if (!empty($sessionData['idClasse'])) {
            foreach ($classes as $c) {
                if ($c->getId() == $sessionData['idClasse']) {
                    $selectedClasseNom = $c->getNom();
                    break;
                }
            }
        }
        if (!empty($sessionData['idEtablissement'])) {
            foreach ($etablissements as $et) {
                if ($et->getId() == $sessionData['idEtablissement']) {
                    $selectedEtabNom = $et->getNom();
                    break;
                }
            }
        }

        Controller::renderView("inscriptions/form/step{$step}", [
            'step' => $step,
            'classes' => $classes,
            'niveaux' => $niveaux,
            'etablissements' => $etablissements,
            'selectedClasseNom' => $selectedClasseNom,
            'selectedEtabNom' => $selectedEtabNom,
            'anneeActive' => $anneeActive,
            'old' => $sessionData,
            'errors' => []
        ]);
    }
}
