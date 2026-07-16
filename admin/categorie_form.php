<?php
$sousDossier = true;
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$modeEdition = $id > 0;
$titrePage = $modeEdition ? "Modifier la rubrique" : "Nouvelle rubrique";
require_once __DIR__ . '/../includes/header.php';

$erreurs = [];
$libelle = '';

if ($modeEdition) {
    $categorieExistante = recupererCategorieParId($pdo, $id);
    if (!$categorieExistante) {
        echo '<p class="message-vide">Catégorie introuvable.</p>';
        require_once __DIR__ . '/../includes/footer.php';
        exit;
    }
    $libelle = $categorieExistante['libelle'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle'] ?? '');

    if ($libelle === '') {
        $erreurs[] = "Le libellé est obligatoire.";
    } elseif (mb_strlen($libelle) > 20) {
        $erreurs[] = "Le libellé ne doit pas dépasser 20 caractères.";
    }

    if (empty($erreurs)) {
        if ($modeEdition) {
            $stmt = $pdo->prepare("UPDATE Categorie SET libelle = :libelle WHERE id = :id");
            $stmt->execute(['libelle' => $libelle, 'id' => $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO Categorie (libelle) VALUES (:libelle)");
            $stmt->execute(['libelle' => $libelle]);
        }
        header('Location: categories.php');
        exit;
    }
}
?>

<h1><?= $modeEdition ? "Modifier la rubrique" : "Ajouter une rubrique" ?></h1>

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
    <label for="libelle">Nom de la rubrique (20 caractères max.)</label>
    <input type="text" id="libelle" name="libelle" maxlength="20" value="<?= e($libelle) ?>" required>

    <div class="actions-formulaire">
        <button type="submit" class="bouton bouton-primaire">
            <?= $modeEdition ? 'Enregistrer' : 'Ajouter' ?>
        </button>
        <a class="bouton bouton-secondaire" href="categories.php">Annuler</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
