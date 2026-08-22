# 📓 Journal de Développement — Gestion Scolaire

**Nom & Prénom :** Adja Coura Ndour
**Projet :** Gestion Scolaire & Inscriptions — PHP / POO / MVC

## 1. Les principales étapes

### 🔹 Phase 1 — Base de données

* Création des tables : élèves, utilisateurs, classes, inscriptions, années scolaires, établissements, transferts, etc.
* Création des classes PHP correspondantes.
* Utilisation de la POO pour mieux organiser les données.

### 🔹 Phase 2 — Organisation du projet

* Mise en place de l'architecture **MVC**.
* Création des contrôleurs, services et repositories.
* Mise en place de la gestion des sessions, des formulaires et de la base de données.
* Ajout de la pagination et des filtres.

### 🔹 Phase 3 — Composer et namespaces

* Mise en place de **Composer et PSR-4**.
* Suppression des nombreux `require_once`.
* Organisation du projet avec des namespaces.
* Création d'un système de requêtes avec `Request` pour gérer GET, POST et les fichiers.
* Sécurisation du formulaire d'inscription en 4 étapes.

## 2. Difficultés rencontrées

### Gestion des fichiers

Les nombreux `require_once` rendaient le projet difficile à gérer.
  - **Solution :** utilisation de Composer pour charger automatiquement les classes.

### Problèmes avec les sessions

Le changement vers les namespaces a créé des problèmes avec les anciennes sessions.
  - **Solution :** nettoyage et sécurisation des sessions.

### Erreur de nommage

Une erreur dans le nom de `StatutInscription` empêchait son chargement.
  - **Solution :** correction du nom pour respecter les conventions.

### Gestion des formulaires

L'utilisation directe de `$_GET`, `$_POST` et `$_FILES` rendait le code moins propre.
  - **Solution :** création de la classe `Request`.

### Inscription en 4 étapes

Il fallait conserver les informations saisies entre chaque étape.
  - **Solution :** utilisation de la session pour sauvegarder temporairement les données, puis enregistrement final dans la base de données.
