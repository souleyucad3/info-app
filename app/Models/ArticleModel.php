<?php

namespace App\Models;

use PDO;

class ArticleModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listForHome(?int $categorieId = null): array
    {
        if ($categorieId) {
            $stmt = $this->pdo->prepare(
                "SELECT Article.*, Categorie.libelle AS categorie_libelle
                 FROM Article
                 JOIN Categorie ON Article.categorie = Categorie.id
                 WHERE Article.categorie = :cat
                 ORDER BY Article.dateCreation DESC"
            );
            $stmt->execute(['cat' => $categorieId]);
            return $stmt->fetchAll();
        }

        $stmt = $this->pdo->query(
            "SELECT Article.*, Categorie.libelle AS categorie_libelle
             FROM Article
             JOIN Categorie ON Article.categorie = Categorie.id
             ORDER BY Article.dateCreation DESC"
        );

        return $stmt->fetchAll();
    }

    public function findWithCategory(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT Article.*, Categorie.libelle AS categorie_libelle
             FROM Article
             JOIN Categorie ON Article.categorie = Categorie.id
             WHERE Article.id = :id"
        );
        $stmt->execute(['id' => $id]);
        $article = $stmt->fetch();

        return $article ?: null;
    }

    public function create(string $titre, string $contenu, int $categorie): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Article (titre, contenu, categorie) VALUES (:titre, :contenu, :categorie)"
        );
        $stmt->execute([
            'titre' => $titre,
            'contenu' => $contenu,
            'categorie' => $categorie,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $titre, string $contenu, int $categorie): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE Article
             SET titre = :titre, contenu = :contenu, categorie = :categorie, dateModification = NOW()
             WHERE id = :id"
        );
        $stmt->execute([
            'titre' => $titre,
            'contenu' => $contenu,
            'categorie' => $categorie,
            'id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM Article WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
