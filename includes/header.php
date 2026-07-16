<?php
require_once __DIR__ . '/fonctions.php';

$pdo = $GLOBALS['pdo'] ?? null;
$listeCategories = $pdo instanceof PDO ? recupererCategories($pdo) : [];
$prefixe = isset($sousDossier) ? '../' : '';

// Petite mise en forme de la date du jour, façon dateline de presse
$moisFr = [1=>'janv.',2=>'févr.',3=>'mars',4=>'avr.',5=>'mai',6=>'juin',7=>'juil.',8=>'août',9=>'sept.',10=>'oct.',11=>'nov.',12=>'déc.'];
$aujourdhui = sprintf('%d %s %d', date('j'), $moisFr[(int) date('n')], date('Y'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titrePage) ? e($titrePage) . ' — ' : '' ?>Info Actu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,500;1,9..144,600&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $prefixe ?>css/style.css">
</head>
<body>

<div class="bandeau">
    <div class="conteneur bandeau-haut">
        <p class="bandeau-date"><?= e($aujourdhui) ?> — Dakar</p>
        <p class="bandeau-baseline">L'actualité du Sénégal et d'ailleurs, sans détour</p>
    </div>

    <div class="conteneur bandeau-logo">
        <a href="<?= $prefixe ?>index.php" class="logo">Info<span class="logo-accent">Actu</span></a>
        <div class="bandeau-outils">
            <a href="<?= $prefixe ?>admin/categories.php" class="lien-outil">Rubriques</a>
            <a href="<?= $prefixe ?>admin/article_form.php" class="bouton bouton-primaire">Publier un article</a>
        </div>
    </div>

    <nav class="rubriques">
        <div class="conteneur rubriques-liste">
            <a href="<?= $prefixe ?>index.php" class="rubrique-lien<?= (!isset($_GET['categorie']) && basename($_SERVER['PHP_SELF']) === 'index.php') ? ' rubrique-active' : '' ?>">À la une</a>
            <?php foreach ($listeCategories as $cat): ?>
                <?php $actif = isset($_GET['categorie']) && (int) $_GET['categorie'] === (int) $cat['id']; ?>
                <a href="<?= $prefixe ?>index.php?categorie=<?= $cat['id'] ?>"
                   class="rubrique-lien <?= teinteCategorie($cat['id']) ?><?= $actif ? ' rubrique-active' : '' ?>">
                    <?= e($cat['libelle']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
</div>

<main class="conteneur contenu-principal">
