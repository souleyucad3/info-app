<?php
$sousDossier = true; // indique à header/footer qu'on est dans /admin
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$modeEdition = $id > 0;
$titrePage = $modeEdition ? "Modifier l'article" : "Publier un article";
require_once __DIR__ . '/../includes/header.php';
$erreurs = [];

// Valeurs par défaut du formulaire
$article = [
    'titre' => '',
    'contenu' => '',
    'categorie' => '',
];

if ($modeEdition) {
    $stmt = $pdo->prepare("SELECT * FROM Article WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $articleExistant = $stmt->fetch();
    if (!$articleExistant) {
        echo '<p class="message-vide">Article introuvable.</p>';
        require_once __DIR__ . '/../includes/footer.php';
        exit;
    }
    $article = $articleExistant;
}

// Traitement de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article['titre'] = trim($_POST['titre'] ?? '');
    $article['contenu'] = trim($_POST['contenu'] ?? '');
    $article['categorie'] = (int) ($_POST['categorie'] ?? 0);

    if ($article['titre'] === '') {
        $erreurs[] = "Le titre est obligatoire.";
    }
    if ($article['contenu'] === '') {
        $erreurs[] = "Le contenu est obligatoire.";
    }
    if ($article['categorie'] <= 0) {
        $erreurs[] = "Veuillez choisir une catégorie.";
    }

    if (empty($erreurs)) {
        if ($modeEdition) {
            $stmt = $pdo->prepare(
                "UPDATE Article
                 SET titre = :titre, contenu = :contenu, categorie = :categorie, dateModification = NOW()
                 WHERE id = :id"
            );
            $stmt->execute([
                'titre' => $article['titre'],
                'contenu' => $article['contenu'],
                'categorie' => $article['categorie'],
                'id' => $id,
            ]);
            header('Location: ../article.php?id=' . $id);
            exit;
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO Article (titre, contenu, categorie) VALUES (:titre, :contenu, :categorie)"
            );
            $stmt->execute([
                'titre' => $article['titre'],
                'contenu' => $article['contenu'],
                'categorie' => $article['categorie'],
            ]);
            $nouvelId = $pdo->lastInsertId();
            header('Location: ../article.php?id=' . $nouvelId);
            exit;
        }
    }
}
?>

<h1><?= $modeEdition ? "Modifier l'article" : "Ajouter un article" ?></h1>

<?php if (!empty($erreurs)): ?>
    <div class="alerte alerte-erreur">
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="formulaire">
    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" value="<?= e($article['titre']) ?>" required>

    <label for="categorie">Catégorie</label>
    <select id="categorie" name="categorie" required>
        <option value="">-- Choisir une catégorie --</option>
        <?php foreach ($listeCategories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= (int) $article['categorie'] === (int) $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['libelle']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="contenu">Contenu</label>
    <textarea id="contenu" name="contenu" rows="10" required><?= e($article['contenu']) ?></textarea>

    <div class="actions-formulaire">
        <button type="submit" class="bouton bouton-primaire">
            <?= $modeEdition ? 'Enregistrer les modifications' : "Publier l'article" ?>
        </button>
        <a class="bouton bouton-secondaire" href="<?= $modeEdition ? '../article.php?id=' . $id : '../index.php' ?>">Annuler</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
