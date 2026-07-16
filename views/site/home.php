<?php require_once APP_ROOT . '/includes/header.php'; ?>

<?php if ($categorieActive): ?>
    <div class="fil-rubrique">
        <a href="index.php">À la une</a> <span aria-hidden="true">/</span> <?= e($categorieActive['libelle']) ?>
    </div>
<?php endif; ?>

<?php if (!$articleVedette): ?>
    <p class="message-vide">Aucun article à afficher pour le moment. <a href="admin/article_form.php">Publier le premier ?</a></p>
<?php else: ?>

    <article class="une <?= teinteCategorie($articleVedette['categorie']) ?>">
        <p class="une-dateline">
            <span class="tag-categorie"><?= e($articleVedette['categorie_libelle']) ?></span>
            <span class="une-date"><?= formaterDate($articleVedette['dateCreation']) ?></span>
        </p>
        <h1 class="une-titre"><a href="article.php?id=<?= $articleVedette['id'] ?>"><?= e($articleVedette['titre']) ?></a></h1>
        <p class="une-accroche"><?= e(resume($articleVedette['contenu'], 220)) ?></p>
        <a class="une-lien" href="article.php?id=<?= $articleVedette['id'] ?>">Lire l'article complet →</a>
    </article>

    <?php if (!empty($articles)): ?>
        <h2 class="titre-section">
            <?= $categorieActive ? 'Autres articles de la rubrique' : 'Le reste de l\'actualité' ?>
        </h2>
        <div class="grille-articles">
            <?php foreach ($articles as $article): ?>
                <article class="carte-article <?= teinteCategorie($article['categorie']) ?>">
                    <p class="carte-dateline">
                        <span class="tag-categorie"><?= e($article['categorie_libelle']) ?></span>
                        <span class="carte-date"><?= formaterDate($article['dateCreation']) ?></span>
                    </p>
                    <h3><a href="article.php?id=<?= $article['id'] ?>"><?= e($article['titre']) ?></a></h3>
                    <p class="carte-extrait"><?= e(resume($article['contenu'])) ?></p>
                    <a class="lien-lire-plus" href="article.php?id=<?= $article['id'] ?>">Lire la suite →</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php require_once APP_ROOT . '/includes/footer.php'; ?>
