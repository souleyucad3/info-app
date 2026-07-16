# Info Actu — Version 2 (MVC PHP)

Application d'actualités refactorisée en MVC tout en conservant le design, les pages et l'identité visuelle de la version précédente.

## Identité visuelle

- **Palette** : indigo profond (`#1C2B45`) pour le bandeau, papier chaud (`#F3EEE1`) pour le fond,
  et trois accents — brique, or et pétrole — attribués dynamiquement à chaque rubrique
  (calculés par l'id de catégorie, donc valables même si vous ajoutez ou supprimez des rubriques).
- **Typographies** : Fraunces (italique) pour le logo et les gros titres, Inter pour le texte
  courant et les formulaires, IBM Plex Mono pour les datelines et les tags de rubrique
  (effet "tampon de rédaction").
- **Signature** : la page d'accueil met le dernier article en avant comme la "Une" d'un
  journal, avec la suite de l'actualité en dessous ; la page de détail reprend une lettrine
  sur le premier paragraphe.

## Structure du projet

```
infoactu_app/
├── database.sql              # Script de création de la base de données
├── config.php                # Connexion PDO à la base de données
├── index.php                 # Accueil : article vedette + reste de l'actualité
├── article.php                # Page de détail d'un article
├── app/
│   ├── bootstrap.php         # Chargement automatique + initialisation commune
│   ├── Controllers/          # Contrôleurs MVC
│   └── Models/               # Accès aux données (articles, catégories)
├── views/                    # Vues HTML conservant le design d'origine
├── includes/
│   ├── header.php            # Bandeau + navigation par rubriques
│   ├── footer.php            # Pied de page
│   └── fonctions.php         # Fonctions utilitaires (échappement, résumé, dates, couleurs)
├── admin/
│   ├── article_form.php      # Ajout ET modification d'un article (même formulaire)
│   ├── article_supprimer.php # Suppression d'un article
│   ├── categories.php        # Liste des rubriques
│   ├── categorie_form.php    # Ajout ET modification d'une rubrique
│   └── categorie_supprimer.php # Suppression d'une rubrique
├── css/
│   └── style.css
└── js/
    └── script.js
```

## Installation

1. Créer la base de données en important le script :
   ```bash
   mysql -u root -p < database.sql
   ```
   Cela crée la base `infoactu`, les tables `Categorie` et `Article`, quelques
   données de test, ainsi que l'utilisateur `infoactu_user` (mot de passe `passer`).

2. Placer le dossier `infoactu_app` dans le répertoire servi par votre serveur
   PHP (ex. `htdocs` pour XAMPP/WAMP), ou lancer le serveur intégré de PHP :
   ```bash
   cd infoactu_app
   php -S localhost:8000
   ```

3. Ouvrir `http://localhost:8000/` dans le navigateur.

## Fonctionnalités couvertes

- Page d'accueil avec un article vedette et le reste des actualités, toutes rubriques confondues.
- Filtrage par rubrique via la navigation (`index.php?categorie=ID`).
- Page de détail d'un article (`article.php?id=ID`).
- CRUD complet sur les articles (ajout, modification, suppression) dans `admin/`.
- CRUD complet sur les rubriques (ajout, modification, suppression) dans `admin/`.
- Toutes les données proviennent de la base MySQL (aucune donnée codée en dur).
- La suppression d'une rubrique encore utilisée par des articles est bloquée
  grâce à la contrainte de clé étrangère (message d'erreur affiché à l'utilisateur).

## Basculer entre les versions

Le projet est désormais organisé en deux versions Git distinctes :

- `v1` : version procédurale d'origine.
- `v2` : version MVC conservant le même design.

Pour passer de l'une à l'autre en local :

```bash
git checkout v1
git checkout v2
```

Si vous voulez repartir d'un état propre après le changement de version, pensez à vérifier le statut avec :

```bash
git status
```

## Pistes d'évolution pour les versions suivantes

- Séparer clairement les couches Modèle / Vue / Contrôleur.
- Ajouter une pagination sur la liste des articles.
- Ajouter un champ "portée" (Sénégal / International) mentionné dans le
  cahier des charges, avec un filtre dédié.
- Ajouter une authentification pour protéger l'espace `admin/`.
