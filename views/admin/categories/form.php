<?php require_once APP_ROOT . '/includes/header.php'; ?>

<h1><?= $modeEdition ? 'Modifier la rubrique' : 'Ajouter une rubrique' ?></h1>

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

<?php require_once APP_ROOT . '/includes/footer.php'; ?>
