# CEET - Système de Suivi des Transactions Prépayées

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue)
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
✅ Génération de rapports et statistiques par période/partenaire
✅ Alertes automatiques sur les transactions et imports problématiques

---

## 🚀 Fonctionnalités

### 1. Gestion des Transactions

- Import automatique de fichiers CSV (dépôt quotidien par partenaire)
- Validation et contrôle des doublons (par référence de transaction)
- Filtrage avancé (partenaire, date, compteur, statut)
- Export CSV des données filtrées
- Détection automatique des échecs

### 2. Tableau de Bord

- Vue synthétique des transactions du jour précédent
- Statistiques par partenaire
- Graphique d'évolution (7 derniers jours) et taux de réussite
- Alertes récentes

### 3. Statistiques

- Montant total, nombre de transactions, montant moyen, transactions échouées
- Filtres par partenaire et période (jour/mois/année/personnalisée)
- Comparaison entre deux périodes
- Graphique d'évolution des ventes

### 4. Rapports

- Génération à la demande (quotidien, hebdomadaire, mensuel, personnalisé), pour un partenaire ou tous
- Statistiques calculées en temps réel sur la période choisie (nombre de transactions, réussies/échouées, montant, taux de réussite)
- Génération automatique mensuelle planifiée (par partenaire, le 1er de chaque mois)
- Détail des transactions de la période + graphique d'évolution par jour
- Export CSV (résumé + détail)

### 5. Système d'Alertes

- Notifications automatiques pour transactions échouées et imports en erreur
- Filtrage par type et partenaire
- Historique des alertes, nettoyage automatique (> 30 jours)

### 6. Import Automatisé

- Dépôt de fichiers CSV dans `storage/app/imports/auto/{MOOV,YAS,SPT,CORIS}`, import automatique quotidien via le scheduler
- Import manuel via l'interface (`/imports/create`)
- Validation des lignes, logs d'import détaillés (lignes importées/rejetées, erreurs)
- Traitement asynchrone via une file d'attente (Laravel Queue)

### 7. Gestion des utilisateurs et des rôles

- Trois rôles : `admin`, `gestionnaire`, `partenaire`
- Authentification via Laravel Breeze
- Gestion des comptes réservée aux administrateurs (`/users`)

---

## 💻 Stack Technique

- **Framework** : Laravel 12
- **PHP** : 8.2+ (testé avec PHP 8.4)
- **Base de données** : MySQL 8.0
- **Frontend** : Bootstrap 5 (CDN) + Chart.js + Font Awesome, sur des vues Blade classiques
  *(Tailwind CSS n'est utilisé que pour le squelette Laravel Breeze d'origine — login/register/profil utilisent Bootstrap via le layout CEET.)*
- **Queue** : Laravel Queue (base de données)
- **Scheduler** : Laravel Scheduler (Cron)
- **Charte graphique** : orange CEET (`#e8590c` / `#ffc233`), cf. `resources/views/layouts/app.blade.php`

---

## 📦 Installation

### Prérequis

- PHP 8.2 ou supérieur
- Composer
- MySQL 8.0 ou supérieur
- Node.js 18+ / npm (pour compiler les assets)
- Extensions PHP : mbstring, openssl, PDO, tokenizer, XML, cURL

### Étapes d'installation

1. **Cloner le projet**

    ```bash
    git clone <url-du-repo>
    cd Suivis_transactions
    ```

2. **Installer les dépendances**

    ```bash
    composer install
    npm install
    ```

3. **Configuration de l'environnement**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Configurer la base de données**

   Éditez le fichier `.env` :

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=ceet_suivi_transactions
    DB_USERNAME=root
    DB_PASSWORD=votre_mot_de_passe

    QUEUE_CONNECTION=database
    APP_LOCALE=fr
    APP_FALLBACK_LOCALE=fr
    ```

5. **Créer la base de données**

    ```sql
    CREATE DATABASE ceet_suivi_transactions CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    ```

6. **Exécuter les migrations**

    ```bash
    php artisan migrate
    ```

7. **Peupler la base de données (partenaires + comptes de test)**

    ```bash
    php artisan db:seed
    ```

8. **Créer le lien de stockage public et compiler les assets**

    ```bash
    php artisan storage:link
    npm run build
    ```

   Les dossiers `storage/app/imports/auto/{MOOV,YAS,SPT,CORIS}` sont déjà présents dans le dépôt (suivis via des `.gitignore` imbriqués) : rien à créer manuellement.

9. **Démarrer le serveur de développement**

    ```bash
    php artisan serve
    ```

   L'application sera accessible à : <http://localhost:8000> (redirige vers `/login`).

### Comptes de test (via `php artisan db:seed`)

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@ceet.tg` | `password` |
| Gestionnaire | `gestionnaire@ceet.tg` | `password` |
| Partenaire | `partenaire@ceet.tg` | `password` |

---

## ⚙️ Configuration

### Import automatique

Pour activer l'import automatique quotidien, ajoutez cette ligne dans le crontab :

```bash
* * * * * cd /chemin/vers/le/projet && php artisan schedule:run >> /dev/null 2>&1
```

En développement, `php artisan schedule:work` exécute le scheduler en continu.

### Queue Worker

Pour traiter les jobs en arrière-plan (import CSV notamment) :

```bash
php artisan queue:work
```

En développement, `composer run dev` lance en parallèle le serveur, la queue, les logs (`pail`) et Vite.

### Configuration des emails

Dans `.env`, configurez votre serveur SMTP :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=votre_email
MAIL_PASSWORD=votre_mot_de_passe
MAIL_FROM_ADDRESS=noreply@ceet.tg
```

---

## 📊 Structure de la Base de Données

### Tables principales

- **users** : Comptes utilisateurs (rôle : admin / gestionnaire / partenaire)
- **partenaires** : MOOV, YAS, SPT, CORIS (`code`, `type`, coordonnées)
- **clients** : Clients identifiés par numéro de compteur
- **transactions** : Transactions de recharge, liées à un partenaire, un fichier d'import et un client
- **fichier_imports** : Historique des imports CSV (statut, nombre de lignes totales/importées/rejetées, erreurs)
- **alertes** : Notifications système (`type` : transaction_echouee, fichier_import, anomalie, autre)
- **rapports** : Rapports générés (par période, éventuellement filtrés par partenaire)
- **cumul_ventes** : Cumul quotidien des ventes par partenaire

---

## 📄 Format du fichier CSV d'import

Séparateur **point-virgule** (`;`), sans en-tête attendu (la première ligne est ignorée). Colonnes, dans l'ordre :

| # | Colonne | Description | Exemple |
|---|---------|-------------|---------|
| 1 | Référence transaction | Identifiant unique de la transaction | `41021385685` |
| 2 | Numéro compteur | Compteur CEET du client | `10 3017 073001` |
| 3 | Date transaction | Format `d/m/Y H:i` | `01/07/2025 00:00` |
| 4 | Unité | Code unité opérateur | `100902` |
| 5 | Opérateur | Nom de l'opérateur | `MOOV` |
| 6 | Numéro reçu | Numéro de téléphone/reçu | `20751243` |
| 7 | KWH | Quantité d'énergie (virgule ou point décimal) | `42` |
| 8 | Montant achat | Montant de l'achat | `5000` |
| 9 | Jeton | Code de recharge | `11812114202401592310` |
| 10 | Échec | `oui` ou `non` | `non` |
| 11 | Client | Nom du client | `BOKO KODJO AMEGANVI` |

Des exemples de fichiers sont disponibles dans `tests/Fixtures/csv/` (utilisés par les tests automatisés).

---

## 🎯 Utilisation

### Dashboard

Page d'accueil (`/`) : statistiques du jour précédent, graphiques d'évolution, transactions par partenaire, alertes récentes.

### Transactions (`/transactions`)

Filtres (partenaire, statut, dates, numéro de compteur), export CSV, détail par transaction avec historique du compteur.

### Imports (`/imports`)

Import manuel (`/imports/create`) ou automatique (dépôt dans `storage/app/imports/auto/{CODE}`). Suivi du statut et des erreurs par ligne.

### Alertes (`/alertes`)

Liste filtrable par type/partenaire/date, détail par alerte.

### Statistiques (`/statistiques`)

KPIs et graphique d'évolution filtrables par partenaire et période, avec comparaison entre deux périodes.

### Rapports (`/rapports`)

1. **Rapports** → **Nouveau rapport**
2. Choisissez le type, un partenaire (optionnel) et la période
3. Le rapport est généré immédiatement à partir des transactions réelles de la période
4. Consultez le détail ou téléchargez-le en CSV

### Utilisateurs (`/users`, réservé aux administrateurs)

Création, modification et suppression des comptes.

---

## 🛠️ Maintenance

### Commandes utiles

```bash
# Voir les tâches planifiées
php artisan schedule:list

# Exécuter manuellement une tâche
php artisan schedule:run

# Style de code (Laravel Pint)
./vendor/bin/pint

# Lancer les tests
php artisan test

# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Tâches planifiées (`routes/console.php`)

| Tâche | Fréquence | Action |
|---|---|---|
| Import automatique | Tous les jours à 8h00 | Import des fichiers CSV déposés par partenaire |
| Nettoyage des alertes | Toutes les semaines | Suppression des alertes de plus de 30 jours |
| Génération des rapports mensuels | Le 1er de chaque mois à 9h00 | Un rapport par partenaire pour le mois précédent |

---

## 📞 Support

Pour toute question ou problème : <support@ceet.tg>

---

## 👨‍💻 Développé pour

**Compagnie Énergie Électrique du Togo (CEET)**

Projet de mémoire visant à moderniser le suivi des transactions de crédits prépayés.

---

**Version** : 1.1.0
**Framework** : Laravel 12
