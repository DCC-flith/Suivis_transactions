# Guide de Démarrage Rapide

## Installation et configuration

### 1. Créer la base de données MySQL

```sql
CREATE DATABASE ceet_suivi_transactions CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configuration

Copiez `.env.example` vers `.env` et modifiez :

```env
DB_CONNECTION=mysql
DB_DATABASE=ceet_suivi_transactions
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe

QUEUE_CONNECTION=database
```

### 4. Générer la clé d'application

```bash
php artisan key:generate
```

### 5. Exécuter les migrations

```bash
php artisan migrate
```

### 6. Peupler les données de base

```bash
php artisan db:seed --class=PartenaireSeeder
```

### 7. Créer les dossiers de stockage

```bash
php artisan storage:link
mkdir -p storage/app/imports/auto/MOOV
mkdir -p storage/app/imports/auto/YAS
mkdir -p storage/app/imports/auto/SPT
mkdir -p storage/app/imports/auto/CORIS
```

### 8. Lancer le serveur

```bash
php artisan serve
```

Accédez à : <http://localhost:8000>

## Tester l'application

### 1. Lancer le queue worker (dans un autre terminal)

```bash
php artisan queue:work
```

### 2. Créer des données de test

Vous pouvez utiliser Tinker pour créer quelques transactions de test :

```bash
php artisan tinker
```

Puis exécutez :

```php
$partenaire = App\Models\Partenaire::where('code', 'MOOV')->first();

$client = App\Models\Client::create([
    'numero_compteur' => '10 3017 073001',
    'nom' => 'Test Client',
    'telephone' => '+228 90 00 00 00'
]);

for ($i = 0; $i < 20; $i++) {
    App\Models\Transaction::create([
        'partenaire_id' => $partenaire->id,
        'client_id' => $client->id,
        'numero_compteur' => $client->numero_compteur,
        'reference_transaction' => 'TEST' . time() . $i,
        'numero_recu' => '2075' . rand(1000, 9999),
        'date_transaction' => now()->subDays(rand(0, 7)),
        'montant' => rand(500, 10000),
        'kwh' => rand(5, 100),
        'jeton' => str_pad(rand(0, 99999999999999999999), 20, '0'),
        'statut' => rand(0, 10) > 2 ? 'reussie' : 'echouee',
        'operateur_unite' => '100902 MOOV'
    ]);
}

exit;
```

### 3. Tester les tâches planifiées

```bash
php artisan schedule:list
php artisan schedule:run
```

## Fonctionnalités à tester

1. **Dashboard** : <http://localhost:8000>
   - Vérifiez les statistiques
   - Consultez les graphiques

2. **Transactions** : <http://localhost:8000/transactions>
   - Testez les filtres
   - Exportez en CSV

3. **Import** : <http://localhost:8000/imports/create>
   - Importez un fichier CSV de test

4. **Alertes** : <http://localhost:8000/alertes>
   - Consultez les alertes générées

5. **Rapports** : <http://localhost:8000/rapports>
   - Générez un rapport personnalisé

## Problèmes courants

### Erreur de connexion à la base de données

- Vérifiez que MySQL est démarré
- Vérifiez les credentials dans `.env`

### Erreur de permissions

```bash
chmod -R 775 storage bootstrap/cache
```

### Queue ne fonctionne pas

- Assurez-vous que `QUEUE_CONNECTION=database` dans `.env`
- Lancez `php artisan queue:work`

### Les vues ne s'affichent pas correctement

```bash
php artisan view:clear
php artisan cache:clear
```

## Structure du projet

```
app/
├── Http/Controllers/     # Contrôleurs
│   ├── DashboardController.php
│   ├── TransactionController.php
│   ├── ImportController.php
│   └── ...
├── Models/              # Modèles Eloquent
│   ├── Transaction.php
│   ├── Partenaire.php
│   └── ...
├── Jobs/                # Jobs de traitement
│   └── ImportTransactionsJob.php
│
database/
├── migrations/          # Migrations de base de données
└── seeders/             # Seeders
    └── PartenaireSeeder.php
│
resources/
└── views/               # Vues Blade
    ├── layouts/
    │   └── app.blade.php
    ├── dashboard/
    ├── transactions/
    └── imports/
│
routes/
├── web.php              # Routes web
└── console.php          # Tâches planifiées
```

## Prochaines étapes

1. Ajoutez plus de données de test
2. Testez l'import de fichiers CSV
3. Configurez les emails pour les alertes
4. Configurez le cron pour les tâches automatiques
5. Personnalisez l'interface selon vos besoins
