<?php
use App\Core\Helpers;
use App\Core\SessionManager;
?>

<div class="entete">
    <div>
        <div class="surtitre">SCOLARITÉ</div>
        <h1>Élèves & inscriptions</h1>
        <p class="description">
            Gérez le dossier de l'élève de son admission jusqu'à sa sortie de l'établissement.
        </p>
    </div>
    <a href="<?php Helpers::pathUrl("inscription/form"); ?>" class="btn" style="text-decoration: none; display: inline-flex; align-items: center;">
        ＋ Inscrire un élève
    </a>
</div>

<div class="actions">

    <a href="<?php Helpers::pathUrl("inscription/form"); ?>" class="action" style="text-decoration: none; color: inherit;">
        <div class="icon vert">♧</div>
        <div><b>Inscription</b><small>Créer un nouveau dossier</small></div>
        <span class="arrow">→</span>
    </a>

    <div class="action">
        <div class="icon violet">▣</div>
        <div><b>Réinscription</b><small>Passage à la nouvelle année</small></div>
        <span class="arrow">→</span>
    </div>

    <div class="action">
        <div class="icon bleu">↓</div>
        <div><b>Transfert entrant</b><small>Élève venant d'une autre école</small></div>
        <span class="arrow">→</span>
    </div>

    <div class="action">
        <div class="icon jaune">↑</div>
        <div><b>Transfert sortant</b><small>Archiver un départ</small></div>
        <span class="arrow">→</span>
    </div>

</div>

<form method="GET" action="<?php Helpers::pathUrl("inscription") ?>" id="filterForm" class="filtres">

    <input class="search" id="search" name="search" value="<?= htmlspecialchars($filteredTableau->getFilter('search') ?? '') ?>"
        placeholder="Nom, matricule ou responsable...">

    <select id="classe" name="classe" onchange="this.form.submit()">
        <option value="0">Toutes les classes</option>
        <?php foreach ($classes ?? [] as $classe): ?>
            <option value="<?= $classe->getId() ?>" <?= (($filteredTableau->getFilter("classe") ?? 0) == $classe->getId()) ? 'selected' : '' ?>>
                <?= htmlspecialchars($classe->getNom()) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select class="filter-select" name="statut" onchange="this.form.submit()">
        <option value="0">Tous les statuts</option>
        <?php foreach ($statuts as $statut): ?>
            <option value="<?= htmlspecialchars($statut->value) ?>" <?= $filteredTableau->getFilter("statut") === $statut->value ? 'selected' : '' ?>>
                <?= htmlspecialchars($statut->value) ?>
            </option>
        <?php endforeach ?>
    </select>

    <span class="nombre">
        <b id="total"><?= $pagination->getTotalElements() ?? 0 ?></b> élève(s)
    </span>
</form>

<div class="table">

    <table>
        <thead>
            <tr>
                <th>ÉLÈVE</th>
                <th>MATRICULE</th>
                <th>CLASSE</th>
                <th>ÉTABLISSEMENT</th>
                <th>RESPONSABLE</th>
                <th>BOURSE</th>
                <th>STATUT</th>
                <th style="text-align: right; padding-right: 20px;">ACTIONS</th>
            </tr>
        </thead>

        <tbody id="liste">
            <?php if (empty($inscriptions)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #82918c;">
                        Aucun élève ne correspond aux critères de recherche.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($inscriptions as $inscription): ?>
                    <tr>
                        <td>
                            <div class="eleve">
                                <?php $photo = $inscription->getEleve()->getPhotoIdentite(); ?>
                                <?php if (!empty($photo)): ?>
                                    <div class="mini" style="background: none; overflow: hidden; padding: 0;">
                                        <img src="<?= htmlspecialchars($photo) ?>" alt="Photo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                    </div>
                                <?php else: ?>
                                    <div class="mini">
                                        <?php
                                            $nomEl = $inscription->getEleve()->getNomComplet();
                                            $parts = explode(' ', trim($nomEl));
                                            $init = '';
                                            foreach ($parts as $p) {
                                                if (!empty($p)) $init .= strtoupper($p[0]);
                                            }
                                            echo substr($init, 0, 2);
                                        ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <strong><?= htmlspecialchars($inscription->getEleve()->getNom()) ?></strong>
                                    <small>Né(e) le <?= $inscription->getEleve()->getDateNaissance()->format('d/m/Y') ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-family: monospace; font-weight: bold; color: #087455;">
                                <?= htmlspecialchars($inscription->getEleve()->getMatricule()) ?>
                            </span>
                        </td>
                        <td>
                            <div class="classe">
                                <strong><?= htmlspecialchars($inscription->getNiveauClasse()->getNom()) ?></strong>
                                <small><?= htmlspecialchars($inscription->getNiveauClasse()->getNiveau()->getNom()) ?></small>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($inscription->getEtablissement()->getNom()) ?></td>
                        <td>
                            <div class="resp">
                                <strong><?= htmlspecialchars($inscription->getEleve()->getResponsable()->getNomComplet()) ?></strong>
                                <small><?= htmlspecialchars($inscription->getEleve()->getResponsable()->getTelephone()) ?></small>
                            </div>
                        </td>
                        <td>
                            <span style="font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px; background: #f3f4f6; color: #374151;">
                                <?= htmlspecialchars($inscription->getBourse()->value) ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            $statutVal = $inscription->getStatut()->value ?? '';
                            $couleur = 'non';
                            if ($statutVal === 'INSCRIT') {
                                $couleur = 'inscrit';
                            }
                            if ($statutVal === 'EN ATTENTE') {
                                $couleur = 'attente';
                            }
                            ?>
                            <span class="badge <?= $couleur ?>"><?= htmlspecialchars($statutVal) ?></span>
                        </td>
                        <td style="text-align: right; padding-right: 20px;">
                            <button type="button" class="voir" title="Dossier élève" onclick="ouvrirDossier(this)"
                                data-nom="<?= htmlspecialchars($inscription->getEleve()->getNom()) ?>"
                                data-matricule="<?= htmlspecialchars($inscription->getEleve()->getMatricule()) ?>"
                                data-naissance="<?= $inscription->getEleve()->getDateNaissance()->format('d/m/Y') . ($inscription->getEleve()->getLieuNaissance() ? ' à ' . htmlspecialchars($inscription->getEleve()->getLieuNaissance()) : '') ?>"
                                data-sexe="<?= $inscription->getEleve()->getSexe() === 'F' ? 'Féminin' : 'Masculin' ?>"
                                data-classe="<?= htmlspecialchars($inscription->getNiveauClasse()->getNom()) ?>"
                                data-niveau="<?= htmlspecialchars($inscription->getNiveauClasse()->getNiveau()->getNom()) ?>"
                                data-etab="<?= htmlspecialchars($inscription->getEtablissement()->getNom()) ?>"
                                data-responsable="<?= htmlspecialchars($inscription->getEleve()->getResponsable()->getNomComplet()) ?>"
                                data-telephone="<?= htmlspecialchars($inscription->getEleve()->getResponsable()->getTelephone()) ?>"
                                data-email="<?= htmlspecialchars($inscription->getEleve()->getResponsable()->getEmail() ?? 'Non renseigné') ?>"
                                data-adresse="<?= htmlspecialchars($inscription->getEleve()->getResponsable()->getAdresse() ?? 'Non renseignée') ?>"
                                data-bourse="<?= htmlspecialchars($inscription->getBourse()->value) ?>"
                                data-statut="<?= htmlspecialchars($inscription->getStatut()->value) ?>"
                                data-photo="<?= htmlspecialchars($inscription->getEleve()->getPhotoIdentite() ?? '') ?>"
                            >👁</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <span>
            <?php
            $totalElements = $pagination->getTotalElements() ?? 0;
            $start = $pagination->getStart() ?? 0;
            $end = $pagination->getEnd() ?? 0;
            $currentPage = $pagination->getCurrentPage() ?? 0;
            $totalPages =  $pagination->getTotalPages() ?? 0;

            if ($totalElements > 0): ?>
                Affichage de <b><?= $start ?></b> à <b><?= $end ?></b> sur <b><?= $totalElements ?></b> élève(s)
            <?php else: ?>
                0 élève
            <?php endif; ?>
        </span>

        <?php
            $params = [];
            if ($filteredTableau->getFilter('classe')) $params['classe'] = $filteredTableau->getFilter('classe');
            if ($filteredTableau->getFilter('statut')) $params['statut'] = $filteredTableau->getFilter('statut');
            if ($filteredTableau->getFilter('search')) $params['search'] = $filteredTableau->getFilter('search');
            $queryString = http_build_query($params);
            $querySuffix = $queryString ? '&' . $queryString : '';
        ?>

        <div class="pagination">
            <?php if ($currentPage > 1): ?>
                <a href="?page=<?= ($currentPage - 1) . $querySuffix ?>" class="page-link" title="Page précédente">&laquo;</a>
            <?php else: ?>
                <span class="page-link disabled">&laquo;</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i == $currentPage): ?>
                    <span class="page-link active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?page=<?= $i . $querySuffix ?>" class="page-link"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="?page=<?= ($currentPage + 1) . $querySuffix ?>" class="page-link" title="Page suivante">&raquo;</a>
            <?php else: ?>
                <span class="page-link disabled">&raquo;</span>
            <?php endif; ?>
        </div>
    </div>

</div>

<div class="modal" id="dossierModal" onclick="if(event.target===this) fermerDossier()">
    <div class="modal-box">
        <button type="button" class="close" onclick="fermerDossier()">&times;</button>
        <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 16px;">
            <div class="mini" id="modalAvatar" style="width: 50px; height: 50px; border-radius: 12px; font-size: 16px; overflow: hidden; padding: 0;"></div>
            <div>
                <h2 id="modalNom" style="margin: 0 0 4px 0; font-size: 18px; color: #102f28;"></h2>
                <span id="modalMatricule" style="font-family: monospace; font-weight: bold; color: #087455; font-size: 13px;"></span>
            </div>
        </div>
        <div class="modal-details">
            <div>
                <strong>Classe / Établissement</strong>
                <span id="modalClasseEtab"></span>
            </div>
            <div>
                <strong>Date de naissance</strong>
                <span id="modalNaissance"></span>
            </div>
            <div>
                <strong>Sexe</strong>
                <span id="modalSexe"></span>
            </div>
            <div>
                <strong>Responsable</strong>
                <span id="modalResponsable"></span>
            </div>
            <div>
                <strong>Téléphone</strong>
                <span id="modalTelephone"></span>
            </div>
            <div>
                <strong>Bourse</strong>
                <span id="modalBourse"></span>
            </div>
            <div>
                <strong>Statut</strong>
                <span id="modalStatut"></span>
            </div>
            <div>
                <strong>Email Responsable</strong>
                <span id="modalEmail"></span>
            </div>
        </div>
    </div>
</div>

<script>
function ouvrirDossier(btn) {
    const d = btn.dataset;
    document.getElementById('modalNom').textContent = d.nom || '';
    document.getElementById('modalMatricule').textContent = d.matricule || '';
    document.getElementById('modalClasseEtab').textContent = (d.classe || '') + ' (' + (d.etab || '') + ')';
    document.getElementById('modalNaissance').textContent = d.naissance || '';
    document.getElementById('modalSexe').textContent = d.sexe || '';
    document.getElementById('modalResponsable').textContent = d.responsable || '';
    document.getElementById('modalTelephone').textContent = d.telephone || '';
    document.getElementById('modalEmail').textContent = d.email || '';
    document.getElementById('modalBourse').textContent = d.bourse || '';
    document.getElementById('modalStatut').textContent = d.statut || '';
    const av = document.getElementById('modalAvatar');
    if (d.photo) {
        av.innerHTML = '<img src="' + d.photo + '" alt="Photo" style="width:100%;height:100%;object-fit:cover;border-radius:12px;">';
    } else {
        av.innerHTML = '<span style="display:flex;align-items:center;justify-content:center;width:100%;height:100%;background:#eef5f2;color:#387263;font-weight:bold;">' + (d.nom || 'EL').substring(0, 2).toUpperCase() + '</span>';
    }
    document.getElementById('dossierModal').classList.add('active');
}

function fermerDossier() {
    document.getElementById('dossierModal').classList.remove('active');
}
</script>
