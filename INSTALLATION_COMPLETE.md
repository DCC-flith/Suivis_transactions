# Système de Suivi des Transactions Prépayées - CEET

## ✅ Installation terminée

Le système de suivi des transactions de crédits prépayés pour la CEET est maintenant **complètement configuré**.

---

## 🔐 Authentification

**Laravel Breeze** a été installé avec succès.

### Comptes de test créés

1. **Administrateur**
   - Email : `admin@ceet.tg`
   - Mot de passe : `password`

2. **Utilisateur de test**
   - Email : `test@ceet.tg`
   - Mot de passe : `password`

### Connexion

```
http://localhost:8000/login
```

---

## 📦 Fonctionnalités complètes

### ✅ Authentication (Laravel Breeze)

- Login / Logout
- Inscription d'utilisateurs
- Réinitialisation de mot de passe
- Vérification d'email
- Profil utilisateur

### ✅ Dashboard

- Statistiques de la veille (transactions totales, réussies, échouées, montant)
- Graphique d'évolution sur 7 jours
- Graphique en camembert du taux de réussite
- Répartition par partenaire
- Alertes récentes

### ✅ Transactions

- Liste avec filtres (date, partenaire, statut, compteur)
- Page de détail complète avec :
  - Informations générales de la transaction
  - Détails client (historique)
  - Détails compteur avec historique
  - Informations financières
- Export CSV

### ✅ Imports

- Import manuel avec upload CSV
- Import automatique via scheduler (dossiers créés)
- Liste des imports avec statut
- Page de détail avec :
  - Statistiques (lignes totales, importées, erreurs)
  - Barre de progression en temps réel
  - Liste des erreurs détaillées
  - Transactions importées
  - Auto-refresh si import en cours

### ✅ Alertes

- Liste avec filtres (type, priorité, lu/non lu, partenaire)
- Cartes de statistiques (total, non lues, haute priorité)
- Badges de priorité et type
- Page de détail avec marquage automatique comme "lu"
- Bouton "Marquer tout comme lu"

### ✅ Rapports

- Liste avec filtres (type, partenaire)
- Création avec :
  - Sélection de type (journalier, hebdomadaire, mensuel)
  - Sélection de partenaire (optionnel)
  - Plage de dates
  - Boutons de suggestion de période (aujourd'hui, hier, semaine, mois)
- Page de détail avec :
  - Statistiques principales (total, réussies, échouées, montant)
  - Taux de réussite en grand format
  - Graphique d'évolution par jour
  - Liste complète des transactions
- Téléchargement CSV

---

## 🗂️ Structure de la base de données

7 tables créées et migrées :

1. **users** - Utilisateurs (Breeze)
2. **partenaires** - MOOV, YAS, SPT, CORIS
3. **clients** - Informations clients
4. **transactions** - Transactions de crédits
5. **fichier_imports** - Historique des imports
6. **alertes** - Alertes du système
7. **rapports** - Rapports générés
8. **cumul_ventes** - Cumuls quotidiens par partenaire

---

## ⚙️ Import automatique

### Dossiers créés

```
storage/app/imports/auto/MOOV/
storage/app/imports/auto/YAS/
storage/app/imports/auto/SPT/
storage/app/imports/auto/CORIS/
```

### Fonctionnement

1. Déposer les fichiers CSV dans le dossier du partenaire correspondant
2. Le scheduler s'exécute **chaque jour à 8h00** (configuré dans `routes/console.php`)
3. Les fichiers sont automatiquement importés
4. Les fichiers traités sont archivés

### Activer le scheduler

```bash
# Ajouter cette ligne dans cron (Linux/Mac) :
* * * * * cd /chemin/vers/projet && php artisan schedule:run >> /dev/null 2>&1

# Ou lancer manuellement pour tester :
php artisan schedule:work
```

---

## 📝 Format CSV attendu (MOOV)

```csv
Numero Compteur;Montant;Date Transaction;Reference;Statut;Message;Client;Telephone;Email;kWh;Jeton
12345678;5000;2026-01-09 10:30:00;REF123456;SUCCESS;Transaction réussie;Jean Dupont;90123456;jean@example.com;25.5;1234-5678-9012-3456
```

### Colonnes

- **Numero Compteur** (obligatoire)
- **Montant** (obligatoire)
- **Date Transaction** (obligatoire, format: Y-m-d H:i:s)
- **Reference** (obligatoire, unique)
- **Statut** (SUCCESS ou FAILED)
- **Message** (message d'erreur si échec)
- **Client** (nom du client)
- **Telephone** (optionnel)
- **Email** (optionnel)
- **kWh** (optionnel)
- **Jeton** (optionnel, code de recharge)

---

## 🚀 Démarrage

### 1. Lancer le serveur

```bash
php artisan serve
```

### 2. Lancer le worker de queue (dans un autre terminal)

```bash
php artisan queue:work
```

### 3. Accéder à l'application

```
http://localhost:8000/login
```

### 4. Se connecter avec

- Email : `admin@ceet.tg`
- Mot de passe : `password`

---

## 📊 Tâches automatiques configurées

### 1. Import automatique

- **Fréquence** : Tous les jours à 8h00
- **Action** : Import des fichiers CSV des partenaires

### 2. Nettoyage des alertes

- **Fréquence** : Tous les lundis à 2h00
- **Action** : Suppression des alertes lues de plus de 30 jours

### 3. Génération des rapports mensuels

- **Fréquence** : Le 1er de chaque mois à 9h00
- **Action** : Création automatique des rapports mensuels

---

## 🎯 Pages disponibles

| Route | Description |
|-------|-------------|
| `/` | Dashboard |
| `/transactions` | Liste des transactions |
| `/transactions/{id}` | Détail d'une transaction |
| `/imports` | Liste des imports |
| `/imports/create` | Importer manuellement |
| `/imports/{id}` | Détail d'un import |
| `/alertes` | Liste des alertes |
| `/alertes/{id}` | Détail d'une alerte |
| `/rapports` | Liste des rapports |
| `/rapports/create` | Créer un rapport |
| `/rapports/{id}` | Détail d'un rapport |
| `/profile` | Profil utilisateur |

---

## 🔧 Commandes artisan utiles

```bash
# Créer un nouvel utilisateur
php artisan tinker
>>> User::create(['name' => 'Nom', 'email' => 'email@example.com', 'password' => Hash::make('password'), 'email_verified_at' => now()]);

# Vider les alertes lues
php artisan tinker
>>> Alerte::where('lu', true)->delete();

# Tester l'import d'un fichier
php artisan tinker
>>> ImportTransactionsJob::dispatch(FichierImport::first());

# Générer un rapport mensuel
php artisan tinker
>>> $rapport = Rapport::create([...]);

# Vider la queue
php artisan queue:flush

# Voir les jobs en échec
php artisan queue:failed
```

---

## 🎨 Personnalisation

### Couleurs CEET

- **Primaire** : `#005eb8` (Bleu CEET)
- **Secondaire** : `#ffc107` (Jaune/Orange)

Ces couleurs sont définies dans le layout : `resources/views/layouts/app.blade.php`

---

## 📱 Responsive

Le système est entièrement responsive et s'adapte aux écrans mobiles, tablettes et desktop.

---

## ✅ Tests recommandés

1. **Connexion** : Se connecter avec les comptes de test
2. **Import manuel** : Uploader un fichier CSV via `/imports/create`
3. **Consultation** : Naviguer dans les transactions, alertes, rapports
4. **Création de rapport** : Créer un rapport pour une période donnée
5. **Import automatique** : Déposer un fichier dans `storage/app/imports/auto/MOOV/` et tester le scheduler

---

## 🐛 Dépannage

### Le scheduler ne fonctionne pas

```bash
# Tester manuellement
php artisan schedule:run

# Ou lancer en mode watch (test)
php artisan schedule:work
```

### Les jobs ne s'exécutent pas

```bash
# Vérifier la queue
php artisan queue:work

# Vérifier la table jobs
php artisan tinker
>>> DB::table('jobs')->count();
```

### Erreur 500 sur une page

```bash
# Voir les logs
tail -f storage/logs/laravel.log
```

---

## 📚 Technologies utilisées

- **Laravel 12** (dernier)
- **PHP 8.1+**
- **MySQL 8.0**
- **Bootstrap 5**
- **Chart.js** pour les graphiques
- **Font Awesome** pour les icônes
- **Laravel Breeze** pour l'authentification
- **Laravel Queue** pour les jobs en arrière-plan
- **Laravel Scheduler** pour les tâches automatiques

---

## 🎓 Projet de thèse

Ce système a été développé dans le cadre d'un projet de thèse pour la **Compagnie Énergie Électrique du Togo (CEET)**.

**Objectif** : Suivre et analyser les transactions de crédits prépayés effectuées via les partenaires (MOOV, YAS, SPT, CORIS).

---

## 📝 Auteur

Développé avec ❤️ pour la CEET

---

**Bon développement ! 🚀**
