<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;
use PDO;
use PDOException;

class CategoryController
{
    private CategoryModel $categories;

    public function __construct(PDO $pdo)
    {
        $this->categories = new CategoryModel($pdo);
    }

    public function index(): void
    {
        $sousDossier = true;
        $titrePage = 'Gérer les rubriques';
        $categories = $this->categories->allWithArticleCount();

        require APP_ROOT . '/views/admin/categories/index.php';
    }

    public function form(): void
    {
        $sousDossier = true;
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $modeEdition = $id > 0;
        $titrePage = $modeEdition ? 'Modifier la rubrique' : 'Nouvelle rubrique';
        $erreurs = [];
        $libelle = '';

        if ($modeEdition) {
            $categorieExistante = $this->categories->find($id);
            if (!$categorieExistante) {
                require APP_ROOT . '/views/admin/categories/not-found.php';
                return;
            }
            $libelle = $categorieExistante['libelle'];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $libelle = trim($_POST['libelle'] ?? '');

            if ($libelle === '') {
                $erreurs[] = 'Le libellé est obligatoire.';
            } elseif (mb_strlen($libelle) > 20) {
                $erreurs[] = 'Le libellé ne doit pas dépasser 20 caractères.';
            }

            if (empty($erreurs)) {
                if ($modeEdition) {
                    $this->categories->update($id, $libelle);
                } else {
                    $this->categories->create($libelle);
                }
                header('Location: categories.php');
                exit;
            }
        }

        require APP_ROOT . '/views/admin/categories/form.php';
    }

    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $erreur = null;

        if ($id > 0) {
            try {
                $this->categories->delete($id);
            } catch (PDOException $e) {
                $erreur = 'Impossible de supprimer cette catégorie : elle contient encore des articles.';
            }
        }

        if ($erreur) {
            header('Location: categories.php?erreur=' . urlencode($erreur));
            exit;
        }

        header('Location: categories.php');
        exit;
    }
}
