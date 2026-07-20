# Taches.md - NovaCash

Projet : Simulation d'un operateur de Mobile Money (NovaCash)
Binome : ETU004343 / ETU004368

---

## Livraison - Version 1 (Tag v1)

### Etudiant ETU004343
- Mise en place du squelette du projet CodeIgniter 4 (structure app / public / system / writable)
- Configuration de la base de donnees SQLite embarquee (app/Config/Database.php)
- Redaction du script `base.sql` (tables, vues, donnees de demarrage : prefixes, types d'operation, baremes de frais)
- Espace Client : connexion automatique par numero de telephone (verification des prefixes 020 et 040), creation automatique du compte
- Espace Client : tableau de bord (solde, dernieres operations)
- Espace Client : operations de depot, retrait (avec frais) et transfert (avec frais)
- Espace Client : historique complet des operations

### Etudiant ETU004368
- Charte graphique et design responsive NovaCash (public/assets/css/style.css)
- Page d'accueil publique (choix Espace Client / Espace Operateur)
- Espace Operateur : authentification administrateur
- Espace Operateur : configuration des prefixes valables (ajout, activation/desactivation, suppression)
- Espace Operateur : gestion des types d'operations et des baremes de frais par tranche (ajout, modification, suppression)
- Espace Operateur : situation des gains generes par les frais (retrait et transfert)
- Espace Operateur : situation des comptes clients

---

*Ce fichier sera complete a chaque nouvelle livraison (Version 2, Version 3) avec les nouveaux travaux effectues par chaque etudiant.*
