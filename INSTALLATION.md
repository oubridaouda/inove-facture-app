# 🚀 Guide d'Installation - Plateforme de Génération de Factures

## Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- **PHP** >= 8.1
- **Composer**
- **MySQL** >= 8.0 ou **MariaDB** >= 10.3
- **Node.js** >= 16.x et **npm**
- **Git**

## 📦 Installation Étape par Étape

### 1. Créer le Projet Laravel

```bash
# Créer un nouveau projet Laravel
composer create-project laravel/laravel facture-app

# Aller dans le dossier du projet
cd facture-app
```

### 2. Installer les Dépendances

```bash
# Installer DomPDF pour la génération de PDF
composer require barryvdh/laravel-dompdf

# Installer Laravel Breeze pour l'authentification (optionnel mais recommandé)
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
```

### 3. Configurer la Base de Données

Éditez le fichier `.env` à la racine du projet :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=facture_db
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

Créer la base de données :

```bash
mysql -u root -p
CREATE DATABASE facture_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 4. Copier les Fichiers du Projet

Copiez tous les fichiers générés dans leurs emplacements respectifs :

#### Migrations
```bash
# Copier les migrations dans database/migrations/
cp migrations/*.php database/migrations/
```

#### Modèles
```bash
# Copier les modèles dans app/Models/
cp models/*.php app/Models/
```

#### Contrôleurs
```bash
# Copier les contrôleurs dans app/Http/Controllers/
cp controllers/*.php app/Http/Controllers/
```

#### Services
```bash
# Créer le dossier Services et copier
mkdir -p app/Services
cp services/*.php app/Services/
```

#### Routes
```bash
# Remplacer le fichier routes/web.php
cp routes/web.php routes/web.php
```

#### Seeders
```bash
# Copier les seeders dans database/seeders/
cp seeders/*.php database/seeders/
```

#### Vues PDF
```bash
# Créer le dossier des vues PDF et copier
mkdir -p resources/views/pdf
cp views/pdf/*.php resources/views/pdf/
```

### 5. Configuration de DomPDF

Publier la configuration de DomPDF :

```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### 6. Créer le Lien Symbolique pour le Storage

```bash
php artisan storage:link
```

### 7. Exécuter les Migrations et Seeders

```bash
# Exécuter les migrations
php artisan migrate

# Exécuter les seeders pour créer les données de test
php artisan db:seed
```

### 8. Générer la Clé d'Application

```bash
php artisan key:generate
```

### 9. Compiler les Assets Frontend (si vous utilisez Breeze)

```bash
npm install
npm run build
```

### 10. Démarrer le Serveur

```bash
php artisan serve
```

Votre application sera accessible à : `http://localhost:8000`

## 🔐 Connexion par Défaut

Après avoir exécuté les seeders, vous pouvez vous connecter avec :

- **Email** : `admin@inovetechservice.com`
- **Mot de passe** : `password`

⚠️ **IMPORTANT** : Changez ce mot de passe en production !

## 📁 Structure Finale des Dossiers

```
facture-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php
│   │       ├── ClientController.php
│   │       ├── ProductController.php
│   │       └── DocumentController.php
│   ├── Models/
│   │   ├── Company.php
│   │   ├── Client.php
│   │   ├── Product.php
│   │   ├── Document.php
│   │   └── DocumentItem.php
│   └── Services/
│       ├── DocumentNumberGenerator.php
│       └── PDFGenerator.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_companies_table.php
│   │   ├── 2024_01_01_000002_create_clients_table.php
│   │   ├── 2024_01_01_000003_create_products_table.php
│   │   ├── 2024_01_01_000004_create_documents_table.php
│   │   └── 2024_01_01_000005_create_document_items_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── CompanySeeder.php
├── resources/
│   └── views/
│       └── pdf/
│           ├── proforma.blade.php
│           ├── definitive.blade.php
│           ├── devis.blade.php
│           └── bordereau.blade.php
└── routes/
    └── web.php
```

## 🎨 Créer les Vues Frontend (À faire ensuite)

Les vues frontend (dashboard, clients, produits, documents) ne sont pas encore créées dans ce package. Vous devrez les créer selon vos besoins.

Voici les vues à créer :

### 1. Layout Principal
- `resources/views/layouts/app.blade.php`

### 2. Dashboard
- `resources/views/dashboard/index.blade.php`

### 3. Clients
- `resources/views/clients/index.blade.php`
- `resources/views/clients/create.blade.php`
- `resources/views/clients/edit.blade.php`
- `resources/views/clients/show.blade.php`

### 4. Produits
- `resources/views/products/index.blade.php`
- `resources/views/products/create.blade.php`
- `resources/views/products/edit.blade.php`
- `resources/views/products/show.blade.php`

### 5. Documents
- `resources/views/documents/index.blade.php`
- `resources/views/documents/create.blade.php`
- `resources/views/documents/edit.blade.php`
- `resources/views/documents/show.blade.php`

## 🛠️ Utilisation avec Claude Code

### Créer les Vues Frontend

Vous pouvez utiliser Claude Code pour générer les vues frontend :

```bash
# Dans votre terminal avec Claude Code
claude code create blade views for document management
```

Ou demandez à Claude Code :

- "Crée la vue index pour afficher la liste des clients avec Bootstrap"
- "Génère le formulaire de création de document avec sélection dynamique de produits"
- "Crée le dashboard avec des statistiques et des graphiques"

### Déboguer

Si vous rencontrez des erreurs :

```bash
# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Recompiler les vues
php artisan view:cache

# Voir les logs
tail -f storage/logs/laravel.log
```

## 📝 Configuration Additionnelle

### Configurer l'Upload de Logo

Dans `config/filesystems.php`, assurez-vous que le disque public est configuré :

```php
'disks' => [
    'public' => [
        'driver' => 'local',
        'root' => storage_path('app/public'),
        'url' => env('APP_URL').'/storage',
        'visibility' => 'public',
    ],
],
```

### Permissions des Dossiers

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## 🚀 Déploiement en Production

### 1. Optimiser l'Application

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
npm run build
```

### 2. Variables d'Environnement

Configurez votre `.env` pour la production :

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
```

### 3. Sécurité

- Changez tous les mots de passe par défaut
- Configurez les CORS si nécessaire
- Activez HTTPS
- Configurez les backups de base de données

## 🆘 Résolution de Problèmes

### Erreur : "Class not found"
```bash
composer dump-autoload
```

### Erreur : "Permission denied" sur storage
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Erreur de migration
```bash
php artisan migrate:fresh --seed
```

### PDF ne se génère pas
Vérifiez que la librairie DomPDF est bien installée :
```bash
composer require barryvdh/laravel-dompdf
```

## 📚 Documentation Laravel

Pour plus d'informations sur Laravel :
- https://laravel.com/docs
- https://github.com/barryvdh/laravel-dompdf

## 🎯 Prochaines Étapes

1. ✅ Installer le projet
2. ✅ Tester la génération de PDF
3. 🔲 Créer les vues frontend
4. 🔲 Personnaliser les templates PDF
5. 🔲 Ajouter les fonctionnalités avancées
6. 🔲 Déployer en production

## 💡 Astuce

Utilisez Claude Code pour vous aider à chaque étape :

```
"Claude, peux-tu m'aider à créer la vue index.blade.php pour la gestion des clients avec un tableau responsive et des boutons d'action ?"
```

Bonne chance avec votre projet ! 🚀
