<?php require_once APP_ROOT . '/includes/header.php'; ?>

<div class="entete-page">
    <h1>Gérer les rubriques</h1>
    <a class="bouton bouton-primaire" href="categorie_form.php">+ Nouvelle rubrique</a>
</div>

<?php if (!empty($_GET['erreur'])): ?>
    <div class="alerte alerte-erreur">
        <p><?= e($_GET['erreur']) ?></p>
    </div>
<?php endif; ?>

<table class="tableau-admin">
    <thead>
        <tr>
            <th>Rubrique</th>
            <th>Nombre d'articles</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= e($cat['libelle']) ?></td>
                <td><?= (int) $cat['nb_articles'] ?></td>
                <td class="colonne-actions">
                    <a class="bouton bouton-secondaire" href="categorie_form.php?id=<?= $cat['id'] ?>">Modifier</a>
                    <a class="bouton bouton-danger"
                       href="categorie_supprimer.php?id=<?= $cat['id'] ?>"
                       onclick="return confirm('Supprimer cette catégorie ? Cela n\'est possible que si elle ne contient plus aucun article.');">
                        Supprimer
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once APP_ROOT . '/includes/footer.php'; ?>
