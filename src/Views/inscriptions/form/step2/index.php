<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription - Dossier Élève (Étape 2)</title>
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
            <div class="stepper-line-fill" style="width: 33.33%;"></div>

            <a href="<?php Helpers::pathUrl("inscription/form?step=1"); ?>" class="step completed" style="text-decoration: none;">
                <div class="step-circle">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>
                <div class="step-label">Élève</div>
            </a>

            <div class="step active">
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

            <!-- Step 2: Responsable -->
            <div class="step-content active" id="step2">
                <div class="section">
                    <div class="section-header">
                        <div class="section-number">2</div>
                        <div>
                            <div class="section-title">Responsable légal</div>
                            <div class="section-subtitle">Contact et prise en charge</div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nom complet <span class="required">*</span></label>
                            <input type="text" name="nom_complet_responsable" class="form-input" placeholder="Nom complet du responsable" value="<?= htmlspecialchars($old['responsable_nom_complet'] ?? $old['nom_responsable'] ?? '') ?>">
                            <?php if (!empty($errors['nom_complet_responsable'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['nom_complet_responsable']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Téléphone <span class="required">*</span></label>
                            <input type="tel" name="telephone_responsable" class="form-input" placeholder="+221 77 000 00 00" value="<?= htmlspecialchars($old['telephone'] ?? $old['telephone_responsable'] ?? '') ?>">
                            <?php if (!empty($errors['telephone_responsable'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['telephone_responsable']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email <span class="optional">(facultatif)</span></label>
                            <input type="email" name="email_responsable" class="form-input" placeholder="email@exemple.com" value="<?= htmlspecialchars($old['email'] ?? $old['email_responsable'] ?? '') ?>">
                            <?php if (!empty($errors['email_responsable'])): ?>
                                <span style="color: #dc2626; font-size: 11px; margin-top: 2px; font-weight: 500;"><?= htmlspecialchars($errors['email_responsable']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Adresse <span class="optional">(facultatif)</span></label>
                            <input type="text" name="adresse_responsable" class="form-input" placeholder="Adresse complète" value="<?= htmlspecialchars($old['adresse'] ?? $old['adresse_responsable'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Bourse</label>
                            <select name="bourse" class="form-select">
                                <option value="AUCUNE" <?= (($old['bourse'] ?? 'AUCUNE') === 'AUCUNE') ? 'selected' : '' ?>>Aucune</option>
                                <option value="PARTIELLE" <?= (($old['bourse'] ?? '') === 'PARTIELLE') ? 'selected' : '' ?>>Bourse partielle</option>
                                <option value="COMPLETE" <?= (($old['bourse'] ?? '') === 'COMPLETE') ? 'selected' : '' ?>>Bourse complète</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <a href="<?php Helpers::pathUrl("inscription/form?step=1"); ?>" class="btn btn-secondary" style="text-decoration: none;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7" />
                    </svg>
                    Précédent
                </a>
                <div style="display: flex; gap: 12px;">
                    <a href="<?php Helpers::pathUrl("inscription"); ?>" class="btn btn-secondary" style="text-decoration: none;">Annuler</a>
                    <button type="submit" name="action" value="btnStep2" class="btn btn-primary">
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
