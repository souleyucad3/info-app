<?php
require_once __DIR__ . '/../config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$erreur = null;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM Categorie WHERE id = :id");
        $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        // Violation de la contrainte de clé étrangère : des articles utilisent encore cette catégorie
        $erreur = "Impossible de supprimer cette catégorie : elle contient encore des articles.";
    }
}

if ($erreur) {
    // On retourne à la liste avec un message d'erreur en paramètre
    header('Location: categories.php?erreur=' . urlencode($erreur));
    exit;
}

header('Location: categories.php');
exit;
