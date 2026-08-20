<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription - Dossier Élève (Étape 1)</title>
    <link rel="stylesheet" href="<?php Helpers::asset('insForm.css'); ?>">
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <div class="header-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z" />
                </svg>
            </div>
            <div>
                <div class="header-breadcrumb">Scolarité · Dossier Élève</div>
                <h1 class="header-title">Nouvelle inscription</h1>
                <p class="header-subtitle">Complétez les informations obligatoires puis validez le dossier.</p>
            </div>
        </div>
        <a href="<?php Helpers::pathUrl("inscription"); ?>" class="btn-back" style="text-decoration: none;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Retour aux élèves
        </a>
    </header>

    <!-- Stepper -->
    <div class="stepper">
        <div class="stepper-container">
            <div class="stepper-line"></div>
            <div class="stepper-line-fill" style="width: 0%;"></div>

            <div class="step active">
                <div class="step-circle">1</div>
                <div class="step-label">Élève</div>
            </div>

            <div class="step">
                <div class="step-circle">2</div>
                <div class="step-label">Responsable</div>
            </div>

            <div class="step">
                <div class="step-circle">3</div>
                <div class="step-label">Justificatifs</div>
            </div>

            <div class="step">
                <div class="step-circle">4</div>
                <div class="step-label">Validation</div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <form method="POST" action="<?php Helpers::pathUrl("inscription/form"); ?>">

            <?php if (!empty($errors)): ?>
                <div style="background: #fee2e2; border: 1px solid #f87171; color: #b91c1c; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
                    <?php if (is_array($errors)): ?>
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <?= htmlspecialchars($errors) ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Step 1: Élève -->
            <div class="step-content active" id="step1">
                <div class="section">
                    <div class="section-header">
                        <div class="section-number">1</div>
                        <div>
                            <div class="section-title">Identité de l'élève</div>
                            <div class="section-subtitle">Informations d'état civil</div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Prénom <span class="required">*</span></label>
                            <input type="text" name="prenom_eleve" class="form-input" placeholder="Prénom de l'élève" value="<?= htmlspecialchars($old['prenom'] ?? '') ?>">
                        <?php if (!empty($errors['prenom_eleve'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['prenom_eleve']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nom <span class="required">*</span></label>
                            <input type="text" name="nom_eleve" class="form-input" placeholder="Nom de famille" value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
                           <?php if (!empty($errors['nom_eleve'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['nom_eleve']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Sexe</label>
                            <select name="sexe" class="form-select">
                                <option value="M" <?= (($old['sexe'] ?? 'M') === 'M') ? 'selected' : '' ?>>Masculin</option>
                                <option value="F" <?= (($old['sexe'] ?? '') === 'F') ? 'selected' : '' ?>>Féminin</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Date de naissance <span class="required">*</span></label>
                            <input type="date" name="date_naissance" class="form-input" value="<?= htmlspecialchars($old['date_naissance'] ?? '') ?>">
                            <?php if (!empty($errors['date_naissance'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['date_naissance']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Lieu de naissance</label>
                            <input type="text" name="lieu_naissance" class="form-input" placeholder="Ville, Pays" value="<?= htmlspecialchars($old['lieu_naissance'] ?? '') ?>">
                        </div>
                       <?php if (!empty($errors['lieu_naissance'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['lieu_naissance']) ?></span>
                            <?php endif; ?>
                    </div>
                </div>

                <div class="section">
                    <div class="section-header">
                        <div class="section-number">2</div>
                        <div>
                            <div class="section-title">Affectation scolaire</div>
                            <div class="section-subtitle">Établissement, niveau et classe</div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Établissement <span class="required">*</span></label>
                            <select name="id_etablissement" class="form-select">
                                <option value="">Sélectionner un établissement...</option>
                                <?php foreach ($etablissements ?? [] as $etab): ?>
                                    <option value="<?= $etab->getId() ?>" <?= (($old['id_etablissement'] ?? 1) == $etab->getId()) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($etab->getNom()) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (!empty($errors['id_etablissement'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['id_etablissement']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Niveau</label>
                            <select name="id_niveau" class="form-select">
                                <option value="">Sélectionner un niveau...</option>
                                <?php foreach ($niveaux ?? [] as $niv): ?>
                                    <option value="<?= $niv->getId() ?>" <?= (($old['id_niveau'] ?? '') == $niv->getId()) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($niv->getNom()) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                             <?php if (!empty($errors['id_niveau'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['id_niveau']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Classe / NiveauClasse <span class="required">*</span></label>
                            <select name="id_classe" class="form-select">
                                <option value="">Sélectionner la classe...</option>
                                <?php foreach ($classes ?? [] as $classe): ?>
                                    <option value="<?= $classe->getId() ?>" <?= (($old['id_classe'] ?? 1) == $classe->getId()) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($classe->getNom()) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (!empty($errors['id_classe'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['id_classe']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <div></div>
                <div style="display: flex; gap: 12px;">
                    <a href="<?php Helpers::pathUrl("inscription"); ?>" class="btn btn-secondary" style="text-decoration: none;">Annuler</a>
                    <button type="submit" name="action" value="btnStep1" class="btn btn-primary">
                        Continuer
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </footer>
        </form>
    </main>
</body>

</html>