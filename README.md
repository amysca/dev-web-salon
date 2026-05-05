# 💇‍♀️ dev-web-salon- Salon de Beauté

## 📌 Description
Application web de gestion d’un salon de beauté permettant :

- Création de compte utilisateur
- Connexion sécurisée
- Réservation de rendez-vous
- Gestion du profil utilisateur
- Interface administrateur (services + RDV)

---

## ⚙️ Technologies utilisées

- PHP (POO)
- MySQL
- Bootstrap 5
- XAMPP

---

## 👤 Fonctionnalités Utilisateur

### ✔️ Authentification
- Inscription avec :
  - Nom
  - Email
  - Mot de passe
  - Téléphone
  - Adresse
  - Ville / Pays
  - Date de naissance

- Connexion sécurisée

---

### 📅 Réservation
- Choix d’un service
- Choix date + heure
- Vérification disponibilité (anti double réservation)

---

### 👤 Profil
- Modification :
  - Nom / email
  - Mot de passe
- Affichage :
  - Infos personnelles
  - Historique des RDV
- Annulation de RDV

---

## 🔐 Admin

### Gestion services
- Ajouter
- Modifier
- Supprimer
- Upload image

### Gestion RDV
- Voir tous les RDV
- Statuts :
  - en_attente
  - contacté
  - archivé

---

## 🧠 Sécurité

- Password hash (`password_hash`)
- Sessions PHP
- Protection pages admin
- Vérification disponibilité RDV

---

## 🗃️ Base de données

### Table `users`
- id
- nom
- email (unique)
- password
- telephone
- adresse
- ville
- pays
- date_naissance
- role

### Table `rdv`
- id
- user_id
- service_id
- date
- heure
- statut

---

## 🚀 Installation

1. Importer la base de données
2. Lancer XAMPP (Apache + MySQL)
3. Mettre le projet dans `htdocs`
4. Accéder via :http://localhost/dev-web-salon