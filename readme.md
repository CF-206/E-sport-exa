# E-SPORT-EXA — Plateforme de Centralisation et de Gestion de E-Sport

**E-SPORT-EXA** est une application web dynamique et modulaire développée en PHP (MVC / POO). L'objectif principal de la plateforme est d'offrir une solution unifiée et centralisée pour piloter l'intégralité des activités d'une structure E-Sport multi-jeux. 

Au lieu d'éparpiller la gestion sur plusieurs outils, **E-SPORT-EXA** regroupe au même endroit le suivi des joueurs, l'organisation des plannings d'entraînements (*scrims*), la planification des compétitions et la configuration des différentes équipes selon les jeux du club.

---

## 🎯 Objectifs de l'Application

La plateforme résout ces problématiques de professionnalisation des clubs E-Sport en centralisant quatre grands piliers :

1. **Gestion Multi-Jeux & Multi-Équipes** : Configuration des différents jeux de la structure (Valorant, League of Legends, Rocket League...) et affectation des joueurs
2. **Planification des Entraînements (*Scrims*)** : Organisation et suivi des sessions de préparation pour chaque équipe afin d'optimiser l'assiduité et la progression sportive.
3. **Suivi des Compétitions** : Centralisation du calendrier des tournois, des matchs officiels et historisation des résultats du club.
4. **Administration des Joueurs & Staff** : Gestion fine des profils, attribution des rôles (Administrateur, Coach, Joueur) et suivi rigoureux des présences (gestion des absences).

---

## 🛠️ Architecture du Projet

Le projet est entièrement structuré selon une architecture **MVC (Modèle-Vue-Contrôleur)** couplé à une approche stricte en **Programmation Orientée Objet (POO)**. Cette séparation des responsabilités garantit un code robuste, maintenable et évolutif.

### Schéma de l'Architecture Globale
![Architecture Globale E-Manager](images/screenshots/architecture_mvc.png)

### Structure des Dossiers
L'arborescence suit une logique de découpage modulaire rigoureuse :
```text
E-sport-exa/
├── app/
│   ├── bdd/          # Manager PDO (BDD_manager.php) et scripts SQL
│   ├── controllers/  # Traitement des donnée et affichage des vue + récupération de la donnée en bDD grace au models 
│   ├── models/       # requêtage CRUD (UserModel, EquipeModel, AbsenceModel, EventModel, JeuModel)
│   ├── vues/         # Fichiers d'affichage HTML/CSS/JS (Templates)
|   ├── Router.php    # Moteur de routage personnalisé (Gestion des requêtes GET / POST)
|   └── validator.php # Applique des règle aux valeurs de retoure des formulairs
├── config.php        # Constantes d'environnement et chemins globaux via __DIR__
├── .htaccess         # Réécriture d'URL pour le routage unique
└── index.php         # Point d'entrée de l'application (Bootstrap)
```