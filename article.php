<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/fonctions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare(
    "SELECT Article.*, Categorie.libelle AS categorie_libelle
     FROM Article
     JOIN Categorie ON Article.categorie = Categorie.id
     WHERE Article.id = :id"
);
$stmt->execute(['id' => $id]);
$article = $stmt->fetch();

$titrePage = $article ? $article['titre'] : 'Article introuvable';
require_once __DIR__ . '/includes/header.php';

if (!$article) {
    echo '<p class="message-vide">Cet article n\'existe pas ou a été supprimé. <a href="index.php">Retour à la une</a></p>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Sépare le premier paragraphe (pour la lettrine) du reste du texte
$paragraphes = preg_split('/\r\n|\r|\n/', trim($article['contenu']), -1, PREG_SPLIT_NO_EMPTY);
$premierParagraphe = array_shift($paragraphes);
$premiereLettre = mb_substr($premierParagraphe, 0, 1);
$resteDuParagraphe = mb_substr($premierParagraphe, 1);
?>

<div class="fil-rubrique">
    <a href="index.php">À la une</a> <span aria-hidden="true">/</span>
    <a href="index.php?categorie=<?= $article['categorie'] ?>"><?= e($article['categorie_libelle']) ?></a>
</div>

<article class="detail-article <?= teinteCategorie($article['categorie']) ?>">
    <p class="detail-dateline">
        <span class="tag-categorie"><?= e($article['categorie_libelle']) ?></span>
        <span class="detail-date">
            Publié le <?= formaterDate($article['dateCreation']) ?>
            <?php if ($article['dateModification'] && $article['dateModification'] !== $article['dateCreation']): ?>
                · modifié le <?= formaterDate($article['dateModification']) ?>
            <?php endif; ?>
        </span>
    </p>

    <h1 class="detail-titre"><?= e($article['titre']) ?></h1>

    <div class="corps-article">
        <p><span class="lettrine"><?= e($premiereLettre) ?></span><?= e($resteDuParagraphe) ?></p>
        <?php foreach ($paragraphes as $paragraphe): ?>
            <p><?= e($paragraphe) ?></p>
        <?php endforeach; ?>
    </div>

    <div class="actions-article">
        <a class="bouton bouton-secondaire" href="admin/article_form.php?id=<?= $article['id'] ?>">Modifier</a>
        <a class="bouton bouton-danger"
           href="admin/article_supprimer.php?id=<?= $article['id'] ?>"
           onclick="return confirm('Supprimer définitivement cet article ?');">
            Supprimer
        </a>
    </div>
</article>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
