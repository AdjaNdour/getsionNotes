<?php
use App\Core\Helpers;
use App\Core\SessionManager;

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?php Helpers::asset('inscription.css'); ?>">
    <title>Élèves & inscriptions</title>
</head>

<body>

    <header class="header">
        <div class="logo">
            <a href="<?php Helpers::pathUrl("inscription"); ?>" style="text-decoration: none; color: inherit;">
                ÉCOLE PRIMAIRE AL AMAL
            </a>
        </div>
        <div class="header-right">
            <div class="annee"><span class="point"></span><?= $anneeActive?->getAnnee() ?? ' ' ?></div>
            <div class="profil">
                <?php
                    $userConnected = SessionManager::getData(KEY_USERCONNECT);
                    $nom =  $userConnected->getNomComplet() ?? 'AD';
                    $roleNom = $userConnected->getRole()?->getNom() ?? '';
                ?>
                <div class="avatar">
                    <?php
                        $parts = explode(' ', trim($nom));
                        $initials = '';
                        foreach ($parts as $p) {
                            if (!empty($p)) $initials .= strtoupper($p[0]);
                        }
                        echo substr($initials, 0, 2);
                    ?>
                </div>
                <div class="profil-info">
                    <strong>
                        <?= htmlspecialchars($nom) ?>
                    </strong>

                    <span>
                        <?= htmlspecialchars($roleNom) ?>
                    </span>
                </div>
                <a href="<?php Helpers::pathUrl("logout"); ?>" style="margin-left: 12px; color: #dc2626; text-decoration: none; font-size: 11px; font-weight: bold;" title="Déconnexion">
                    Déconnexion
                </a>
            </div>
        </div>
    </header>

    <main class="container">
        <?= $contentView ?? '' ?>
    </main>
</body>

</html>
