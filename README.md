<div align="center">

# 🍔 Quick-Délices

**Commandez vos plats préférés en quelques clics**

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?logo=jquery&logoColor=white)

<img src="screenshots/accueil.png" alt="Page d’accueil" width="700">

</div>

## 📌 À propos
Application web de commande en ligne pour un restaurant de restauration rapide.
Le client parcourt le menu, remplit son panier et confirme sa commande et gère aussi son compte;
l’administrateur suit les commandes et les gères ainsi que les comptes clients.

Projet de fin d’études de licence professionnelle, FST Settat (2019/2020).

## ✨ Fonctionnalités

| 👤 Client | 🛠️ Administrateur |
|---|---|
| Inscription et connexion | gestion des comptes clients |
| Réinitialisation du mot de passe par e-mail | Commandes en attente |
| Menu et panier | Suppression des commandes traitées |
| Confirmation de commande par e-mail | gestion de profil |
| Gestion du profil et formulaire de contact | |

## 📸 Aperçu

| Menu et panier | Commande | Contact |
|:---:|:---:|:---:|
| <img src="screenshots/connexion.png" width="260"> | <img src="screenshots/inscription.png" width="260"> | <img src="screenshots/commande.png" width="260"> | <img src="screenshots/email_confirmation.jpg" width="260"> | 

## 🚀 Lancer le projet
1. Installer **WampServer** et copier le projet dans `C:\wamp64\www\quick-delices`.
2. Importer `database.sql` dans phpMyAdmin.
3. Vérifier la connexion MySQL (port `3308`, utilisateur `root`, sans mot de passe).
4. Pour les e-mails, renseigner une adresse Gmail et un mot de passe d’application dans les fichiers d’envoi.
5. Ouvrir `http://localhost/quick-delices/templates/Accueil.php`.
