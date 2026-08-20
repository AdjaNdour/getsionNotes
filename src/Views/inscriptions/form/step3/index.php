<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription - Dossier Élève (Étape 3)</title>
    <link rel="stylesheet" href="<?php Helpers::asset('insForm.css'); ?>">
</head>
<body>

<header class="header">
    <div class="header-left">
        <div class="header-icon">
            <svg viewBox="0 0 24 24">
                <path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
            </svg>
        </div>
        <div>
            <div class="header-breadcrumb">Scolarité · Dossier Élève</div>
            <h1 class="header-title">Nouvelle inscription</h1>
            <p class="header-subtitle">Complétez les informations obligatoires puis validez le dossier.</p>
        </div>
    </div>

    <a href="<?php Helpers::pathUrl("inscription"); ?>" class="btn-back" style="text-decoration:none;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Retour aux élèves
    </a>
</header>

<div class="stepper">
    <div class="stepper-container">
        <div class="stepper-line"></div>
        <div class="stepper-line-fill" style="width:66.66%;"></div>

        <a href="<?php Helpers::pathUrl("inscription/form?step=1"); ?>" class="step completed" style="text-decoration:none;">
            <div class="step-circle">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <div class="step-label">Élève</div>
        </a>

        <a href="<?php Helpers::pathUrl("inscription/form?step=2"); ?>" class="step completed" style="text-decoration:none;">
            <div class="step-circle">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <div class="step-label">Responsable</div>
        </a>

        <div class="step active">
            <div class="step-circle">3</div>
            <div class="step-label">Justificatifs</div>
        </div>

        <div class="step">
            <div class="step-circle">4</div>
            <div class="step-label">Validation</div>
        </div>
    </div>
</div>

<main class="main-content">

    <form method="POST" enctype="multipart/form-data" action="<?php Helpers::pathUrl("inscription/form"); ?>">

        <?php if (!empty($errors)): ?>
            <div style="background:#fee2e2;border:1px solid #f87171;color:#b91c1c;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:13px;font-weight:500;">
                <?php if (is_array($errors)): ?>
                    <ul style="margin:0;padding-left:20px;">
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <?= htmlspecialchars($errors) ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="step-content active" id="step3">

            <div class="section">

                <div class="section-header">
                    <div class="section-number">3</div>
                    <div>
                        <div class="section-title">Pièces justificatives</div>
                        <div class="section-subtitle">
                            Ajoutez les documents disponibles au dossier de l'apprenant
                        </div>
                    </div>
                </div>

                <div class="upload-grid">

                    <?php
                        $hasPhoto = !empty($old['photo_identite'] ?? $old['photoIdentite'] ?? null);
                        $hasExtrait = !empty($old['extrait_naissance'] ?? $old['extraitNaissance'] ?? null);
                        $hasCertificat = !empty($old['certificat_medical'] ?? $old['certificat_naissance'] ?? $old['certificatNaissance'] ?? null);
                        $hasBulletin = !empty($old['bulletin'] ?? $old['bulletins'] ?? null);
                    ?>

                    <!-- PHOTO IDENTITE -->
                    <div class="upload-card">

                        <div class="upload-card-header">
                            <div class="upload-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>

                            <div class="upload-badge" id="badge-photo" style="<?= $hasPhoto ? 'background:#dcfce7;color:#166534;' : 'background:#fef3c7;color:#92400e;' ?>">
                                <?= $hasPhoto ? 'Document joint' : 'À fournir' ?>
                            </div>
                        </div>

                        <div class="upload-card-title">Photo d'identité</div>
                        <div class="upload-card-desc">Photo récente de l'élève</div>

                        <input
                            type="file"
                            name="photo_identite"
                            id="photo_identite"
                            accept=".jpg,.jpeg,.png,.webp"
                            hidden
                        >

                        <label for="photo_identite" class="upload-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Choisir une photo
                        </label>

                        <div id="preview_photo" style="margin-top:15px;text-align:center;">
                            <?php if ($hasPhoto): ?>
                                <img src="<?= htmlspecialchars($old['photo_identite'] ?? $old['photoIdentite']) ?>" style="width:160px;height:160px;object-fit:cover;border-radius:10px;border:1px solid #ddd;display:block;margin:10px auto;">
                            <?php endif; ?>
                        </div>

                    </div>


                    <!-- EXTRAIT NAISSANCE -->
                    <div class="upload-card">

                        <div class="upload-card-header">
                            <div class="upload-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>

                            <div class="upload-badge" id="badge-extrait" style="<?= $hasExtrait ? 'background:#dcfce7;color:#166534;' : 'background:#fef3c7;color:#92400e;' ?>">
                                <?= $hasExtrait ? 'Document joint' : 'À fournir' ?>
                            </div>
                        </div>

                        <div class="upload-card-title">Extrait de naissance</div>
                        <div class="upload-card-desc">Copie lisible du document</div>

                        <input
                            type="file"
                            name="extrait_naissance"
                            id="extrait_naissance"
                            accept=".pdf,.jpg,.jpeg,.png"
                            hidden
                        >

                        <label for="extrait_naissance" class="upload-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Choisir le document
                        </label>

                        <div id="preview_extrait" style="margin-top:15px;text-align:center;">
                            <?php if ($hasExtrait): ?>
                                <div style="padding:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;font-size:12px;margin-top:8px;">📄 Document enregistré</div>
                            <?php endif; ?>
                        </div>

                    </div>


                    <!-- CERTIFICAT MEDICAL -->
                    <div class="upload-card">

                        <div class="upload-card-header">
                            <div class="upload-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>

                            <div class="upload-badge" id="badge-certificat" style="<?= $hasCertificat ? 'background:#dcfce7;color:#166534;' : 'background:#fef3c7;color:#92400e;' ?>">
                                <?= $hasCertificat ? 'Document joint' : 'À fournir' ?>
                            </div>
                        </div>

                        <div class="upload-card-title">Certificat médical</div>
                        <div class="upload-card-desc">Aptitude à la vie scolaire</div>

                        <input
                            type="file"
                            name="certificat_medical"
                            id="certificat_medical"
                            accept=".pdf,.jpg,.jpeg,.png"
                            hidden
                        >

                        <label for="certificat_medical" class="upload-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Choisir le document
                        </label>

                        <div id="preview_certificat" style="margin-top:15px;text-align:center;">
                            <?php if ($hasCertificat): ?>
                                <div style="padding:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;font-size:12px;margin-top:8px;">📄 Document enregistré</div>
                            <?php endif; ?>
                        </div>

                    </div>


                    <!-- BULLETINS -->
                    <div class="upload-card">

                        <div class="upload-card-header">
                            <div class="upload-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>

                            <div class="upload-badge" id="badge-bulletins" style="<?= $hasBulletin ? 'background:#dcfce7;color:#166534;' : 'background:#fef3c7;color:#92400e;' ?>">
                                <?= $hasBulletin ? 'Document joint' : 'À fournir' ?>
                            </div>
                        </div>

                        <div class="upload-card-title">Anciens bulletins</div>
                        <div class="upload-card-desc">Dernière année fréquentée</div>

                        <input
                            type="file"
                            name="bulletin[]"
                            id="bulletins"
                            accept=".pdf,.jpg,.jpeg,.png"
                            multiple
                            hidden
                        >

                        <label for="bulletins" class="upload-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Choisir les bulletins
                        </label>

                        <div id="preview_bulletins" style="margin-top:15px;">
                            <?php if ($hasBulletin): ?>
                                <div style="padding:10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;font-size:12px;margin-top:8px;">📄 Bulletin(s) enregistré(s)</div>
                            <?php endif; ?>
                        </div>

                    </div>

                </div>

                <div class="alert-box">
                    <div>
                        <div class="alert-box-title">
                            Vous n'avez pas encore toutes les pièces ?
                        </div>

                        <div class="alert-box-text">
                            Ce n'est pas bloquant. Les documents manquants resteront indiqués « À fournir » dans le dossier.
                        </div>
                    </div>
                </div>

                <div style="margin-top:12px;font-size:11px;color:var(--text-muted);">
                    Formats acceptés : PDF, JPG ou PNG · 5 Mo maximum par fichier.
                </div>

            </div>

        </div>

        <footer class="footer">

            <a href="<?php Helpers::pathUrl("inscription/form?step=2"); ?>"
               class="btn btn-secondary"
               style="text-decoration:none;">

                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>

                Précédent
            </a>

            <div style="display:flex;gap:12px;">

                <a href="<?php Helpers::pathUrl("inscription"); ?>"
                   class="btn btn-secondary"
                   style="text-decoration:none;">
                    Annuler
                </a>

                <button type="submit"
                        name="action"
                        value="btnStep3"
                        class="btn btn-primary">

                    Continuer

                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>

                </button>

            </div>

        </footer>

    </form>

</main>


<script>

function afficherFichier(inputId, previewId, badgeId) {

    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    const badge = document.getElementById(badgeId);

    input.addEventListener('change', function() {

        preview.innerHTML = '';

        if (!this.files.length) {
            badge.textContent = 'À fournir';
            badge.style.background = '#fef3c7';
            badge.style.color = '#92400e';
            return;
        }

        badge.textContent = 'Document joint';
        badge.style.background = '#dcfce7';
        badge.style.color = '#166534';

        Array.from(this.files).forEach(function(fichier) {

            const taille = fichier.size / (1024 * 1024);

            if (taille > 5) {
                preview.innerHTML += '<div style="color:#dc2626;font-size:12px;margin-top:5px;">' + fichier.name + ' dépasse 5 Mo</div>';
                return;
            }

            if (fichier.type.startsWith('image/')) {

                const image = document.createElement('img');

                image.src = URL.createObjectURL(fichier);

                image.style.width = '160px';
                image.style.height = '160px';
                image.style.objectFit = 'cover';
                image.style.borderRadius = '10px';
                image.style.border = '1px solid #ddd';
                image.style.display = 'block';
                image.style.margin = '10px auto';

                preview.appendChild(image);

            } else {

                const fichierElement = document.createElement('div');

                fichierElement.style.padding = '10px';
                fichierElement.style.background = '#f8fafc';
                fichierElement.style.border = '1px solid #e2e8f0';
                fichierElement.style.borderRadius = '8px';
                fichierElement.style.fontSize = '12px';
                fichierElement.style.marginTop = '8px';

                fichierElement.textContent = '📄 ' + fichier.name;

                preview.appendChild(fichierElement);
            }

        });

    });

}


afficherFichier(
    'photo_identite',
    'preview_photo',
    'badge-photo'
);

afficherFichier(
    'extrait_naissance',
    'preview_extrait',
    'badge-extrait'
);

afficherFichier(
    'certificat_medical',
    'preview_certificat',
    'badge-certificat'
);

afficherFichier(
    'bulletins',
    'preview_bulletins',
    'badge-bulletins'
);

</script>

</body>
</html>