# ✂️ HairBook - Système de gestion de rendez-vous pour salon de coiffure

> ⚠️ **Projet en cours de développement**  
> Cette application est encore en phase de développement. Des fonctionnalités sont en cours d'ajout et des améliorations sont prévues.

## 📋 À propos

HairBook est une application web permettant de simplifier la gestion des rendez-vous dans un salon de coiffure.

**Fonctionnalités actuelles :**
- ✅ Page d'accueil moderne
- ✅ Consultation des services
- ✅ Prise de rendez-vous en ligne
- ✅ Gestion des rendez-vous (admin)
- ✅ Génération de QR Codes
- ✅ Envoi d'emails de confirmation
- ✅ Authentification admin sécurisée
- ✅ Tableau de bord admin
- ✅ Rappel automatique 2h avant

**À venir (prochaines versions) :**
- 🔄 Gestion des coiffeurs (multi-coiffeurs)
- 🔄 Calendrier interactif
- 🔄 Paiement en ligne
- 🔄 Application mobile
- 🔄 Avis clients
- 🔄 Statistiques avancées

## 🚀 Technologies utilisées

- **Backend** : Laravel 10 (PHP)
- **Frontend** : HTML, CSS, Bootstrap 5, Tailwind CSS
- **Base de données** : MySQL
- **QR Code** : Simple QrCode
- **Notifications** : Gmail SMTP

## 📦 Installation

```bash
# Cloner le projet
git clone https://github.com/TON_USER/hairbook.git
cd hairbook

# Installer les dépendances
composer install
npm install
npm run build

# Configurer l'environnement
cp .env.example .env
php artisan key:generate

# Configurer la base de données dans .env
# Puis lancer les migrations
php artisan migrate --seed

# Lancer le serveur
php artisan serve