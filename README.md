# CEET - Système de Suivi des Transactions Prépayées

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange)

## 📋 Description

Système web développé pour la Compagnie Énergie Électrique du Togo (CEET) permettant le suivi et la gestion des transactions de crédits prépayés provenant de différents partenaires (Télécoms et Banques).

### Contexte

La CEET vend des crédits prépayés via :

- **Télécoms** : YAS (Togocom), MOOV Africa
- **Banques** : SPT (Société des Postes du Togo), CORIS Bank

Les transactions transitent par **CATVEND** avant d'être enregistrées dans **SUPRIMA**.

### Problématiques résolues

✅ Visibilité en temps réel des transactions pour les partenaires  
✅ Détection rapide des transactions échouées ou en anomalie  
✅ Suivi des cumuls de ventes par jour, période et partenaire  
✅ Génération automatique de rapports et statistiques  
✅ Alertes automatiques sur les transactions problématiques  

---

## 🚀 Fonctionnalités

### 1. Gestion des Transactions

- Import automatique de fichiers CSV (J-1)
- Validation et contrôle des doublons
- Filtrage avancé (partenaire, date, client, statut)
- Export CSV des données filtrées
- Détection automatique des échecs

### 2. Tableau de Bord

- Vue synthétique des transactions du jour précédent
- Statistiques par partenaire
- Graphiques d'évolution (7 derniers jours)
- Taux de réussite en temps réel

### 3. Système d'Alertes

- Notifications automatiques pour transactions échouées
- Alertes sur anomalies d'import
- Priorisation (haute, moyenne, basse)
- Historique des alertes

### 4. Rapports

- Rapports quotidiens, hebdomadaires, mensuels
- Génération automatique planifiée
- Export Excel/CSV
- Statistiques détaillées par partenaire

### 5. Import Automatisé

- Import automatique quotidien (via cron)
- Validation des formats CSV
- Logs d'import détaillés
- Gestion des erreurs et rejets

---

## 💻 Stack Technique

- **Framework** : Laravel 12
- **PHP** : 8.1+
- **Base de données** : MySQL 8.0
- **Frontend** : Bootstrap 5, Chart.js
- **Queue** : Laravel Queue (base de données)
- **Scheduler** : Laravel Scheduler (Cron)

---

## 📦 Installation

### Prérequis

- PHP 8.1 ou supérieur
- Composer
- MySQL 8.0 ou supérieur
- Extension PHP : mbstring, openssl, PDO, tokenizer, XML, cURL

### Étapes d'installation

1. **Cloner le projet**

```bash
git clone <url-du-repo>
cd ceet-suivi-transactions-prepayees
```

1. **Installer les dépendances**

```bash
composer install
```

1. **Configuration de l'environnement**

```bash
cp .env.example .env
php artisan key:generate
```

1. **Configurer la base de données**

Éditez le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ceet_suivi_transactions
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

1. **Créer la base de données**

```sql
CREATE DATABASE ceet_suivi_transactions CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

1. **Exécuter les migrations**

```bash
php artisan migrate
```

1. **Peupler la base de données (partenaires)**

```bash
php artisan db:seed --class=PartenaireSeeder
```

1. **Créer les répertoires de stockage**

```bash
php artisan storage:link
mkdir -p storage/app/imports/auto/{MOOV,YAS,SPT,CORIS}
```

1. **Démarrer le serveur de développement**

```bash
php artisan serve
```

L'application sera accessible à : <http://localhost:8000>

---

## ⚙️ Configuration

### Import automatique

Pour activer l'import automatique quotidien, ajoutez cette ligne dans le crontab :

```bash
* * * * * cd /chemin/vers/le/projet && php artisan schedule:run >> /dev/null 2>&1
```

### Queue Worker

Pour traiter les jobs en arrière-plan :

```bash
php artisan queue:work
```

### Configuration des emails

Dans `.env`, configurez votre serveur SMTP :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=votre_email
MAIL_PASSWORD=votre_mot_de_passe
MAIL_FROM_ADDRESS=noreply@ceet.tg
ALERT_EMAIL=admin@ceet.tg
```

---

## 📊 Structure de la Base de Données

### Tables principales

- **partenaires** : Informations sur les partenaires (MOOV, YAS, SPT, CORIS)
- **clients** : Données des clients (numéro compteur, nom, coordonnées)
- **transactions** : Toutes les transactions de recharge
- **fichier_imports** : Historique des imports CSV
- **alertes** : Notifications et alertes système
- **rapports** : Rapports générés automatiquement
- **cumul_ventes** : Cumul quotidien des ventes par partenaire

---

## 📄 Format du fichier CSV d'import

Le fichier CSV doit contenir les colonnes suivantes :

| Colonne | Description | Exemple |
|---------|-------------|---------|
| 1 | Numéro compteur | `10 3017 073001` |
| 2 | Référence transaction | `41021385685` |
| 3 | Date transaction | `01/07/2025 00:00` |
| 4 | Opérateur/Unité | `100902 MOOV` |
| 5 | Numéro reçu | `20751243` |
| 6 | Montant | `5000` |
| 7 | KWH | `42` |
| 8 | Jeton | `11812114202401592310` |
| 9 | Échec | `oui` ou `non` |
| 10 | Nom client | `BOKO KODJO AMEGANVI` |

---

## 🎯 Utilisation

### Dashboard

Accédez à la page d'accueil pour voir les statistiques du jour précédent et les graphiques d'évolution.

### Consulter les transactions

1. Menu **Transactions**
2. Utilisez les filtres (partenaire, date, statut, numéro compteur)
3. Cliquez sur une transaction pour voir les détails
4. Exportez en CSV si nécessaire

### Importer un fichier

1. Menu **Imports** → **Nouvel import**
2. Sélectionnez le partenaire
3. Choisissez le fichier CSV
4. Cliquez sur **Lancer l'import**

---

## 🛠️ Maintenance

### Commandes utiles

```bash
# Voir les tâches planifiées
php artisan schedule:list

# Exécuter manuellement une tâche
php artisan schedule:run

# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 📞 Support

Pour toute question ou problème :

- Email : <support@ceet.tg>

---

## 👨‍💻 Développé pour

**Compagnie Énergie Électrique du Togo (CEET)**

Projet de mémoire visant à moderniser le suivi des transactions de crédits prépayés.

---

**Version** : 1.0.0  
**Date** : Janvier 2026  
**Framework** : Laravel 12
