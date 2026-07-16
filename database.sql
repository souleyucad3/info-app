CREATE DATABASE IF NOT EXISTS infoactu;
USE infoactu;

DROP TABLE IF EXISTS Article, Categorie;

CREATE TABLE Categorie(
	id int primary key auto_increment,
	libelle varchar(20)
);

CREATE TABLE Article(
	id int primary key auto_increment,
	titre varchar(255),
	contenu text,
	dateCreation datetime DEFAULT NOW(),
	dateModification datetime DEFAULT NOW(),
	categorie int,
	CONSTRAINT fk_categorie_article FOREIGN KEY(categorie) REFERENCES Categorie(id)
);

INSERT INTO Categorie(libelle) VALUES ('Sport'), ('Santé'), ('Education'), ('Politique');

INSERT INTO Article (titre, contenu, categorie, dateCreation, dateModification) VALUES
	('Première victoire du Sénégal en phase de groupes', 'L''équipe nationale du Sénégal a décroché sa première victoire du tournoi face à un adversaire coriace, s''imposant sur le score de 2 buts à 1. Portés par un public venu nombreux, les Lions ont dominé la seconde période et ont su faire la différence grâce à un but marqué à dix minutes de la fin du match. Cette victoire permet à la sélection de prendre la tête de son groupe et relance les espoirs de qualification pour les huitièmes de finale. Le sélectionneur s''est dit satisfait de l''état d''esprit affiché par ses joueurs, tout en soulignant qu''il reste encore des points à améliorer sur le plan défensif avant la prochaine rencontre.', 1, '2026-06-18 08:15:00', '2026-06-18 08:15:00'),
	('Élection présidentielle en Mauritanie : les principaux enjeux', 'La Mauritanie s''apprête à organiser une nouvelle élection présidentielle qui devrait mobiliser plusieurs candidats issus de la majorité comme de l''opposition. Les observateurs s''accordent à dire que les thèmes économiques, notamment l''emploi des jeunes et la gestion des ressources naturelles, occuperont une place centrale dans les débats de campagne. Les autorités électorales ont annoncé la mise en place de mesures destinées à garantir la transparence du scrutin, avec le déploiement d''observateurs nationaux et internationaux dans plusieurs régions du pays. Les résultats définitifs devraient être proclamés dans les jours suivant la clôture des bureaux de vote.', 4, '2026-05-29 13:40:00', '2026-05-29 13:40:00'),
	('Coup d''envoi de la Coupe d''Afrique des Nations', 'La Coupe d''Afrique des Nations a officiellement débuté, avec une cérémonie d''ouverture haute en couleurs qui a rassemblé supporters, officiels sportifs et personnalités du continent. Le match inaugural a opposé le pays hôte à l''une des sélections favorites du tournoi, dans un stade rempli à pleine capacité. Pendant plusieurs semaines, les meilleures équipes africaines vont s''affronter pour tenter de décrocher le trophée continental. De nombreux supporters sénégalais espèrent voir les Lions aller loin dans la compétition, après une préparation jugée encourageante par les observateurs du football local.', 1, '2026-04-11 19:05:00', '2026-04-11 19:05:00'),
	('Nouvelles perspectives autour de l''exploitation pétrolière au Sénégal', 'L''exploitation des gisements pétroliers et gaziers découverts au large des côtes sénégalaises continue de susciter de nombreuses discussions parmi les experts économiques et les autorités locales. Les recettes attendues de cette exploitation devraient permettre de financer plusieurs projets d''infrastructures, tout en posant la question de la répartition équitable de ces ressources entre les différentes régions du pays. Des voix s''élèvent également pour rappeler l''importance d''une gestion transparente et durable de ces revenus, afin d''éviter les écueils rencontrés par d''autres pays producteurs. Le gouvernement a promis la publication régulière de rapports sur l''utilisation des fonds issus de cette exploitation.', 4, '2026-03-22 09:30:00', '2026-03-22 09:30:00'),
	("Inauguration d'un Espace Numérique Ouvert à l'UVS", "L'Université Virtuelle du Sénégal a inauguré un nouvel Espace Numérique Ouvert destiné à faciliter l'accès des étudiants aux ressources pédagogiques numériques. Équipé d'ordinateurs, d'une connexion internet haut débit et de salles de visioconférence, ce nouvel espace vise à réduire la fracture numérique qui touche certains étudiants, notamment ceux résidant loin des grands centres urbains. Les responsables de l'université ont rappelé l'importance de ces infrastructures pour accompagner la croissance du nombre d'inscrits, tout en garantissant un accompagnement pédagogique de qualité. D'autres espaces similaires devraient voir le jour dans les mois à venir dans plusieurs régions du pays.", 3, '2026-02-14 11:20:00', '2026-02-14 11:20:00'),
	('Campagne de sensibilisation contre le paludisme', 'Le ministère de la Santé a lancé une nouvelle campagne nationale de sensibilisation visant à réduire le nombre de cas de paludisme, particulièrement pendant la saison des pluies. Des équipes mobiles sillonnent les quartiers pour distribuer des moustiquaires imprégnées et rappeler les gestes de prévention essentiels, comme l''élimination des eaux stagnantes autour des habitations. Les autorités sanitaires insistent également sur l''importance de consulter rapidement un centre de santé en cas de fièvre persistante, afin de permettre un diagnostic et une prise en charge précoces. Cette campagne s''inscrit dans le cadre d''un plan plus large de lutte contre les maladies transmises par les moustiques.', 2, '2026-01-27 07:45:00', '2026-01-27 07:45:00'),
	('La rentrée scolaire se prépare dans plusieurs régions', 'À l''approche de la rentrée scolaire, les autorités éducatives multiplient les visites de terrain afin de vérifier l''état des infrastructures et la disponibilité des enseignants dans les établissements publics. Plusieurs écoles ont bénéficié de travaux de réhabilitation durant les vacances, notamment la construction de nouvelles salles de classe destinées à réduire les effectifs par classe. Les syndicats d''enseignants ont toutefois rappelé certaines revendications restées sans réponse, en particulier autour des conditions de travail dans les zones rurales. Le ministère de l''Éducation a assuré que des mesures seraient annoncées avant la reprise effective des cours.', 3, '2025-12-19 16:10:00', '2025-12-19 16:10:00'),
	('Adoption d''une nouvelle loi sur la décentralisation', 'Les députés ont adopté en séance plénière une nouvelle loi visant à renforcer les compétences des collectivités territoriales en matière de développement local. Ce texte prévoit notamment un transfert progressif de certaines responsabilités budgétaires vers les régions, ainsi qu''un renforcement des mécanismes de contrôle citoyen sur l''utilisation des fonds publics locaux. Les partisans de la réforme y voient une avancée importante pour rapprocher la décision publique des populations, tandis que certains élus locaux appellent à un accompagnement technique et financier suffisant pour une mise en œuvre réussie. Le texte doit encore être promulgué avant son entrée en vigueur.', 4, '2025-11-08 10:00:00', '2025-11-08 10:00:00');

-- Création de l'utilisateur applicatif (compatible MySQL 8+)
CREATE USER IF NOT EXISTS 'infoactu_user'@'localhost' IDENTIFIED BY 'passer';
GRANT ALL PRIVILEGES ON infoactu.* TO 'infoactu_user'@'localhost';
FLUSH PRIVILEGES;
