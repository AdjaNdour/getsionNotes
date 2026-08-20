<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription - Dossier Élève (Étape 4 - Validation)</title>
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
            <div class="stepper-line-fill" style="width: 100%;"></div>

            <a href="<?php Helpers::pathUrl("inscription/form?step=1"); ?>" class="step completed" style="text-decoration: none;">
                <div class="step-circle">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>
                <div class="step-label">Élève</div>
            </a>

            <a href="<?php Helpers::pathUrl("inscription/form?step=2"); ?>" class="step completed" style="text-decoration: none;">
                <div class="step-circle">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>
                <div class="step-label">Responsable</div>
            </a>

            <a href="<?php Helpers::pathUrl("inscription/form?step=3"); ?>" class="step completed" style="text-decoration: none;">
                <div class="step-circle">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>
                <div class="step-label">Justificatifs</div>
            </a>

            <div class="step active">
                <div class="step-circle">4</div>
                <div class="step-label">Validation</div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <form method="POST" action="<?php Helpers::pathUrl("inscription/form"); ?>">

            <?php if (!empty($error)): ?>
                <div style="background: #fee2e2; border: 1px solid #f87171; color: #b91c1c; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13px; font-weight: 500;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Step 4: Validation -->
            <div class="step-content active" id="step4">
                <div class="section">
                    <div class="section-header">
                        <div class="section-number">4</div>
                        <div>
                            <div class="section-title">Vérification du dossier</div>
                            <div class="section-subtitle">Contrôlez les informations avant l'envoi</div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-header">
                            <div style="display: flex; align-items: center; gap: 14px;">
                                <div class="summary-avatar">
                                    <?php $photoPath = $old['photo_identite'] ?? $old['photoIdentite'] ?? ''; ?>
                                    <?php if (!empty($photoPath)): ?>
                                        <img src="<?= htmlspecialchars($photoPath) ?>" alt="Photo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #e2e8f0; color: #475569; border-radius: 50%; font-weight: 600; font-size: 16px;">
                                            <?= htmlspecialchars(strtoupper(substr($old['prenomEleve'] ?? $old['prenom'] ?? 'E', 0, 1) . substr($old['nomEleve'] ?? $old['nom'] ?? '', 0, 1))) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="summary-name"><?= htmlspecialchars(trim(($old['prenom'] ?? $old['prenomEleve'] ?? '') . ' ' . ($old['nom'] ?? $old['nomEleve'] ?? ''))) ?: 'Élève' ?></div>
                                    <div class="summary-school"><?= htmlspecialchars($selectedEtabNom ?? 'Établissement') ?><?= !empty($selectedClasseNom) ? ' · ' . htmlspecialchars($selectedClasseNom) : '' ?></div>
                                </div>
                            </div>
                            <div class="summary-status">Préinscription</div>
                        </div>

                        <div class="summary-grid">
                            <div class="summary-item">
                                <div class="summary-item-label">Naissance</div>
                                <div class="summary-item-value"><?= htmlspecialchars($old['date_naissance'] ?? $old['dateNaissance'] ?? '') ?><?= !empty($old['lieu_naissance'] ?? $old['lieuNaissance']) ? ' · ' . htmlspecialchars($old['lieu_naissance'] ?? $old['lieuNaissance']) : '' ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-item-label">Responsable</div>
                                <div class="summary-item-value"><?= htmlspecialchars($old['responsable_nom_complet'] ?? $old['nomCompletResponsable'] ?? $old['nom_responsable'] ?? 'Responsable') ?><?= !empty($old['telephone'] ?? $old['telephoneResponsable'] ?? $old['telephone_responsable']) ? ' · ' . htmlspecialchars($old['telephone'] ?? $old['telephoneResponsable'] ?? $old['telephone_responsable']) : '' ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-item-label">Classe / Bourse</div>
                                <div class="summary-item-value"><?= htmlspecialchars($selectedClasseNom ?? 'Non assignée') ?> · Bourse: <?= htmlspecialchars($old['bourse'] ?? 'AUCUNE') ?></div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-item-label">Pièces fournies</div>
                                <div class="summary-item-value">
                                    <?php
                                        $pieces = [];
                                        if (!empty($old['photo_identite'] ?? $old['photoIdentite'])) $pieces[] = "Photo d'identité";
                                        if (!empty($old['extrait_naissance'] ?? $old['extraitNaissance'])) $pieces[] = "Extrait de naissance";
                                        if (!empty($old['certificat_medical'] ?? $old['certificat_naissance'] ?? $old['certificatNaissance'])) $pieces[] = "Certificat médical";
                                        if (!empty($old['bulletin'] ?? $old['bulletins'])) $pieces[] = "Bulletins";
                                        echo !empty($pieces) ? htmlspecialchars(implode(', ', $pieces)) : 'Aucune pièce fournie';
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class="summary-info">
                            <div class="summary-info-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </div>
                            <div class="summary-info-text">Le dossier sera créé avec le statut « INSCRIT » pour l'année scolaire en cours.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <a href="<?php Helpers::pathUrl("inscription/form?step=3"); ?>" class="btn btn-secondary" style="text-decoration: none;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7" />
                    </svg>
                    Précédent
                </a>
                <div style="display: flex; gap: 12px;">
                    <a href="<?php Helpers::pathUrl("inscription"); ?>" class="btn btn-secondary" style="text-decoration: none;">Annuler</a>
                    <button type="submit" name="action" value="btnStep4" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        Créer le dossier
                    </button>
                </div>
            </footer>
        </form>
    </main>
</body>

</html>
