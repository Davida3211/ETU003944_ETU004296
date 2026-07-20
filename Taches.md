# Taches.md - FlexyMoney

Projet : Simulation d'un operateur de Mobile Money FlexyMoney
Binome : 003944 / ETU004296

---

## Livraison - Version 1 (Tag v1)

### Etudiant ETU004296
- Initialisation de la structure du projet CodeIgniter 4 (dossiers app, public, system, writable)
- Configuration de la base de donnees SQLite embarquee (app/Config/Database.php)
- Redaction du script d'initialisation `base.sql` (tables, vues et donnees de depart : prefixes, types d'operation, baremes de frais)
- Espace Client : connexion simplifiee par numero de telephone (verification des prefixes autorises 020 et 040) et creation automatique du compte
- Espace Client : tableau de bord utilisateur (affichage du solde et suivi des dernieres operations)
- Espace Client : execution des operations de depot, retrait et transfert d'argent (avec calcul automatique des frais)
- Espace Client : consultation de l'historique global des transactions

### Etudiant 003944
- Conception de la charte graphique et du design responsive FlexyMoney (public/assets/css/style.css)
- Portail d'accueil pour la redirection (Espace Client ou Espace Operateur)
- Espace Operateur : module de connexion pour l'administrateur
- Espace Operateur : gestion des prefixes de telephone autorises (ajout, activation, desactivation, suppression)
- Espace Operateur : administration des types d'operations et des grilles de frais par tranche (ajout, modification, suppression)
- Espace Operateur : suivi des gains et commissions generes par les frais
- Espace Operateur : vue globale des comptes clients

---

