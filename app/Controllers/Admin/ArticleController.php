<?php

namespace App\Controllers\Admin;

use App\Models\ArticleModel;
use App\Models\CategoryModel;
use PDO;

class ArticleController
{
    private ArticleModel $articles;
    private CategoryModel $categories;

    public function __construct(PDO $pdo)
    {
        $this->articles = new ArticleModel($pdo);
        $this->categories = new CategoryModel($pdo);
    }

    public function form(): void
    {
        $sousDossier = true;
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $modeEdition = $id > 0;
        $titrePage = $modeEdition ? "Modifier l'article" : "Publier un article";
        $erreurs = [];
        $article = [
            'titre' => '',
            'contenu' => '',
            'categorie' => '',
        ];
        $listeCategories = $this->categories->all();

        if ($modeEdition) {
            $articleExistant = $this->articles->findWithCategory($id);
            if (!$articleExistant) {
                require APP_ROOT . '/views/admin/articles/not-found.php';
                return;
            }
            $article = $articleExistant;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $article['titre'] = trim($_POST['titre'] ?? '');
            $article['contenu'] = trim($_POST['contenu'] ?? '');
            $article['categorie'] = (int) ($_POST['categorie'] ?? 0);

            if ($article['titre'] === '') {
                $erreurs[] = 'Le titre est obligatoire.';
            }
            if ($article['contenu'] === '') {
                $erreurs[] = 'Le contenu est obligatoire.';
            }
            if ($article['categorie'] <= 0) {
                $erreurs[] = 'Veuillez choisir une catégorie.';
            }

            if (empty($erreurs)) {
                if ($modeEdition) {
                    $this->articles->update($id, $article['titre'], $article['contenu'], $article['categorie']);
                    header('Location: ../article.php?id=' . $id);
                    exit;
                }

                $nouvelId = $this->articles->create($article['titre'], $article['contenu'], $article['categorie']);
                header('Location: ../article.php?id=' . $nouvelId);
                exit;
            }
        }

        require APP_ROOT . '/views/admin/articles/form.php';
    }

    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->articles->delete($id);
        }

        header('Location: ../index.php');
        exit;
    }
}
