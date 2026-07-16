<?php require_once APP_ROOT . '/includes/header.php'; ?>

<h1><?= $modeEdition ? 'Modifier l\'article' : 'Ajouter un article' ?></h1>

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
            <?= $modeEdition ? 'Enregistrer les modifications' : 'Publier l\'article' ?>
        </button>
        <a class="bouton bouton-secondaire" href="<?= $modeEdition ? '../article.php?id=' . $id : '../index.php' ?>">Annuler</a>
    </div>
</form>

<?php require_once APP_ROOT . '/includes/footer.php'; ?>
