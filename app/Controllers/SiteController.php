<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;
use PDO;

class SiteController
{
    private ArticleModel $articles;
    private CategoryModel $categories;

    public function __construct(PDO $pdo)
    {
        $this->articles = new ArticleModel($pdo);
        $this->categories = new CategoryModel($pdo);
    }

    public function home(): void
    {
        $categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;
        $categorieActive = $categorieId ? $this->categories->find($categorieId) : null;
        $articles = $this->articles->listForHome($categorieId);
        $articleVedette = array_shift($articles);
        $titrePage = 'Accueil';

        require APP_ROOT . '/views/site/home.php';
    }

    public function showArticle(int $id): void
    {
        $article = $this->articles->findWithCategory($id);
        $titrePage = $article ? $article['titre'] : 'Article introuvable';

        require APP_ROOT . '/views/site/article.php';
    }
}
