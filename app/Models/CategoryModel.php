<?php

namespace App\Models;

use PDO;

class CategoryModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM Categorie ORDER BY libelle ASC");
        return $stmt->fetchAll();
    }

    public function allWithArticleCount(): array
    {
        $stmt = $this->pdo->query(
            "SELECT Categorie.*, COUNT(Article.id) AS nb_articles
             FROM Categorie
             LEFT JOIN Article ON Article.categorie = Categorie.id
             GROUP BY Categorie.id
             ORDER BY Categorie.libelle ASC"
        );

        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Categorie WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $categorie = $stmt->fetch();

        return $categorie ?: null;
    }

    public function create(string $libelle): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO Categorie (libelle) VALUES (:libelle)");
        $stmt->execute(['libelle' => $libelle]);
    }

    public function update(int $id, string $libelle): void
    {
        $stmt = $this->pdo->prepare("UPDATE Categorie SET libelle = :libelle WHERE id = :id");
        $stmt->execute(['libelle' => $libelle, 'id' => $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM Categorie WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
