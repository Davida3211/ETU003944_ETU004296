# Taches.md - FlexyMoney

Projet : Simulation d'un operateur de Mobile Money FlexyMoney
Binome : 003944 / ETU004296

---

## Livraison - Version 1 (Tag v1)

### Etudiant ETU004296

* Initialisation de la structure du projet CodeIgniter 4 (dossiers app, public, system, writable)
* Configuration de la base de donnees SQLite embarquee (app/Config/Database.php)
* Redaction du script d'initialisation `base.sql` (tables, vues et donnees de depart : prefixes, types d'operation, baremes de frais)
* Espace Client : connexion simplifiee par numero de telephone (verification des prefixes autorises 020 et 040) et creation automatique du compte
* Espace Client : tableau de bord utilisateur (affichage du solde et suivi des dernieres operations)
* Espace Client : execution des operations de depot, retrait et transfert d'argent (avec calcul automatique des frais)
* Espace Client : consultation de l'historique global des transactions

### Etudiant 003944

* Conception de la charte graphique et du design responsive FlexyMoney (public/assets/css/style.css)
* Portail d'accueil pour la redirection (Espace Client ou Espace Operateur)
* Espace Operateur : module de connexion pour l'administrateur
* Espace Operateur : gestion des prefixes de telephone autorises (ajout, activation, desactivation, suppression)
* Espace Operateur : administration des types d'operations et des grilles de frais par tranche (ajout, modification, suppression)
* Espace Operateur : suivi des gains et commissions generes par les frais
* Espace Operateur : vue globale des comptes clients

---

## Livraison - Version 2 (Tag v2)

### Etudiant ETU004296

* Espace Client : ajout de l'option permettant d'inclure les frais de retrait lors de l'envoi d'argent
* Espace Client : mise a jour du calcul des frais et du montant total paye par l'expediteur
* Espace Client : developpement de l'envoi multiple vers plusieurs numeros avec repartition egale ou personnalisee des montants
* Espace Client : enregistrement des transferts multiples dans l'historique des transactions

### Etudiant 003944

* Espace Operateur : gestion des prefixes des autres operateurs (ajout, activation, desactivation et suppression des prefixes 031, 032, ...)
* Espace Operateur : configuration d'un pourcentage supplementaire de commission pour les transferts vers les autres operateurs
* Espace Operateur : modification de la page "Situation gain via les differents frais" afin de separer les gains des transferts internes et des autres operateurs
* Espace Operateur : creation d'une page affichant la situation des montants a envoyer a chaque operateur
* Espace Operateur : integration des nouvelles fonctionnalites dans l'interface tout en conservant le design responsive

---
