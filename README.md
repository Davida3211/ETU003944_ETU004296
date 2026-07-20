# FlexyMoney — Simulation d'un operateur de Mobile Money

Projet realise avec **PHP / CodeIgniter 4**, base de donnees **SQLite embarquee**, **HTML/CSS/JS** et **Bootstrap 5**.

## Prerequis
- PHP 8.2 ou superieur, avec l'extension `sqlite3` activee
- (Optionnel) Composer, non requis pour lancer le projet

## Installation et lancement

1. Creer la base de donnees a partir du script fourni a la racine :
   ```bash
   sqlite3 writable/database.db < base.sql
   ```
   (Si `sqlite3` n'est pas installe en ligne de commande, importer `base.sql` avec un outil comme DB Browser for SQLite, en pointant vers `writable/database.db`.)

2. Lancer le serveur de developpement depuis la racine du projet :
   ```bash
   php spark serve
   ```

3. Ouvrir le navigateur sur l'adresse affichee (par defaut `http://localhost:8080`).

## Comptes de demonstration

- **Espace Client** : aucune inscription requise, se connecter avec n'importe quel numero commencant par `020` ou `040` (ex : `0201234567`). Le compte est cree automatiquement.
- **Espace Operateur** : identifiant `admin`, mot de passe `admin123`.

## Structure

- `app/Controllers/Client` — controleurs de l'espace client
- `app/Controllers/Admin` — controleurs de l'espace operateur
- `app/Models` — acces aux donnees (prefixes, types d'operation, baremes, clients, transactions)
- `app/Views` — vues (Bootstrap 5, design FlexyMoney)
- `public/assets` — feuilles de style et scripts
- `base.sql` — script de creation des tables, vues et donnees de demarrage
- `Taches.md` — suivi des taches par etudiant a chaque livraison
