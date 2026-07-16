<?php
/**
 * Fonctions utilitaires réutilisées dans toute l'application
 */

// Échappe une chaîne pour l'affichage HTML (protection XSS)
function e($valeur)
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

// Retourne un extrait (résumé) d'un texte, coupé proprement sur un mot
function resume($texte, $longueur = 150)
{
    $texte = strip_tags($texte);
    if (mb_strlen($texte) <= $longueur) {
        return $texte;
    }
    $extrait = mb_substr($texte, 0, $longueur);
    $extrait = mb_substr($extrait, 0, mb_strrpos($extrait, ' '));
    return $extrait . '…';
}

// Formate une date SQL (YYYY-MM-DD HH:MM:SS) en format lisible français
function formaterDate($dateSql)
{
    if (!$dateSql) {
        return '';
    }
    $date = new DateTime($dateSql);
    return $date->format('d/m/Y à H:i');
}

// Récupère toutes les catégories, triées par libellé
function recupererCategories(PDO $pdo)
{
    $requete = $pdo->query("SELECT * FROM Categorie ORDER BY libelle ASC");
    return $requete->fetchAll();
}

// Récupère une catégorie par son id, ou null si absente
function recupererCategorieParId(PDO $pdo, $id)
{
    $stmt = $pdo->prepare("SELECT * FROM Categorie WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $categorie = $stmt->fetch();
    return $categorie ?: null;
}

// Attribue une teinte à une catégorie de façon stable, quel que soit son nom.
// Permet de coder chaque catégorie par une couleur cohérente (filets, tags)
// même quand des catégories sont ajoutées ou supprimées dynamiquement.
function teinteCategorie($idCategorie)
{
    $palette = ['tag-un', 'tag-deux', 'tag-trois', 'tag-quatre'];
    $index = ((int) $idCategorie) % count($palette);
    return $palette[$index];
}
