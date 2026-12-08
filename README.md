# 🚲 Fair'Repair

Plateforme web de mise en relation entre cyclistes et réparateurs de vélos (dépannage rapide ou réparation sur rendez-vous), développée en **PHP 8** et **MySQL** selon une architecture **MVC**.

## ✨ Fonctionnalités principales

- 🏠 **Page d'accueil (`index.php`)** : présentation de la plateforme, mise en avant des prestations phares (dépannage frein, réparation roue) et accès rapide à la connexion ou à l'inscription.
- 👥 **Gestion des rôles** : espaces dédiés pour les **Clients**, les **Réparateurs** et l'**Administrateur**, avec possibilité de basculer vers le mode réparateur si un numéro SIRET est renseigné.
- 🗺️ **Recherche et localisation** : recherche par mots-clés (titre ou description) avec pagination et localisation des réparateurs via une carte interactive.
- 📅 **Prise de rendez-vous et suivi** : réservation selon la durée de la prestation et suivi des statuts (*En attente*, *Accepté*, *Terminé*, *Annulé*).
- 📄 **Facturation PDF (`facture.php`)** : génération et téléchargement automatique d'une facture PDF via **FPDF** dès que la prestation est marquée comme terminée.
- ⭐ **Avis et modération** : dépôt d'avis uniquement après une réparation terminée, système de signalement et tableau de bord de modération.

## 🛠️ Stack technique

- ⚙️ **Back-end** : PHP 8 (PDO), architecture MVC
- 🗄️ **Base de données** : MySQL (via AMPPS / Apache)
- 🎨 **Front-end** : HTML5, CSS3, Bootstrap 5, Bootstrap Icons, JavaScript
- 📦 **Bibliothèques** : FPDF (v1.9) dans `/lib/`, carte interactive (Leaflet / OpenStreetMap)

## 🚀 Installation en local (avec AMPPS)

1. 📥 Cloner le dépôt dans le dossier web d'AMPPS (`www/`) :
   ```bash
   git clone https://github.com/Marione-km/projet_fair-repair.git 
   ```
2. 🛢️ Importer la base de données MySQL dans phpMyAdmin et vérifier les identifiants de connexion dans la configuration PDO.
3. 📂 Vérifier que la bibliothèque **FPDF** est bien présente dans le dossier `lib/`.
4. 🌐 Ouvrir le projet dans le navigateur via l'adresse locale configurée sur AMPPS.
