# 📚 Guide Complet - Plateforme de Génération de Factures

## 🎯 Vue d'ensemble du Projet

### Objectif
Créer une plateforme Laravel pour générer automatiquement :
- Factures Proforma
- Factures Définitives
- Devis
- Bordereaux de Livraison

### Technologies
- **Backend** : Laravel 10/11
- **Base de données** : MySQL
- **PDF** : DomPDF
- **Frontend** : Blade + Tailwind CSS / Bootstrap
- **Assistant** : Claude Code pour l'aide au développement

---

## 🏗️ Architecture de la Base de Données

### Tables Principales

#### 1. **companies** (Entreprises)
```sql
- id (bigint, PK)
- name (string)
- email (string)
- phone1 (string)
- phone2 (string, nullable)
- address (text, nullable)
- rccm (string, nullable)
- ifu (string, nullable)
- logo (string, nullable)
- created_at, updated_at
```

#### 2. **clients**
```sql
- id (bigint, PK)
- name (string)
- email (string, nullable)
- phone (string, nullable)
- address (text, nullable)
- created_at, updated_at
```

#### 3. **products**
```sql
- id (bigint, PK)
- name (string)
- description (text, nullable)
- unit_price (decimal 10,2)
- created_at, updated_at
```

#### 4. **documents**
```sql
- id (bigint, PK)
- document_type (enum: 'proforma', 'definitive', 'devis', 'bordereau')
- document_number (string, unique)
- document_date (date)
- client_id (bigint, FK)
- company_id (bigint, FK)
- subtotal (decimal 10,2)
- tax (decimal 10,2, default 0)
- total (decimal 10,2)
- notes (text, nullable)
- status (enum: 'draft', 'sent', 'paid', 'cancelled')
- related_document_id (bigint, FK nullable) // Pour lier proforma -> définitive
- created_by (bigint, FK)
- created_at, updated_at
```

#### 5. **document_items**
```sql
- id (bigint, PK)
- document_id (bigint, FK)
- product_id (bigint, FK, nullable)
- description (string)
- quantity (integer)
- unit_price (decimal 10,2)
- total (decimal 10,2)
- created_at, updated_at
```

#### 6. **users**
```sql
- id (bigint, PK)
- name (string)
- email (string, unique)
- password (string)
- role (enum: 'admin', 'user')
- created_at, updated_at
```

---

## 📁 Structure des Fichiers Laravel

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── ClientController.php
│   │   ├── ProductController.php
│   │   ├── DocumentController.php
│   │   └── PDFController.php
│   ├── Requests/
│   │   ├── StoreClientRequest.php
│   │   ├── StoreProductRequest.php
│   │   └── StoreDocumentRequest.php
│   └── Middleware/
├── Models/
│   ├── User.php
│   ├── Company.php
│   ├── Client.php
│   ├── Product.php
│   ├── Document.php
│   └── DocumentItem.php
├── Services/
│   ├── DocumentNumberGenerator.php
│   └── PDFGenerator.php
└── Helpers/
    └── helpers.php

database/
├── migrations/
│   ├── 2024_01_01_000001_create_companies_table.php
│   ├── 2024_01_01_000002_create_clients_table.php
│   ├── 2024_01_01_000003_create_products_table.php
│   ├── 2024_01_01_000004_create_documents_table.php
│   └── 2024_01_01_000005_create_document_items_table.php
├── seeders/
│   ├── CompanySeeder.php
│   └── UserSeeder.php
└── factories/

resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php
│   │   └── pdf.blade.php
│   ├── dashboard/
│   │   └── index.blade.php
│   ├── clients/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── products/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── documents/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── show.blade.php
│   │   └── edit.blade.php
│   └── pdf/
│       ├── proforma.blade.php
│       ├── definitive.blade.php
│       ├── devis.blade.php
│       └── bordereau.blade.php
└── css/
    └── app.css

routes/
└── web.php
```

---

## 🔄 Flux de Travail

### Création d'une Facture Proforma

1. **Utilisateur** : Accède à "Créer une facture"
2. **Système** : Affiche le formulaire avec :
   - Sélection du client
   - Type de document (Proforma)
   - Date
   - Liste de produits (ajout dynamique)
3. **Utilisateur** : Remplit et soumet
4. **Système** : 
   - Génère le numéro automatique (ex: 0010/2026/ITS)
   - Calcule les totaux
   - Enregistre en base
   - Génère le PDF
5. **Utilisateur** : Peut visualiser, télécharger ou envoyer par email

### Conversion Proforma → Définitive

1. **Utilisateur** : Clique sur "Convertir en définitive"
2. **Système** : 
   - Crée une nouvelle facture définitive
   - Copie les données de la proforma
   - Génère un nouveau numéro
   - Lie les deux documents (related_document_id)
3. **Utilisateur** : Peut modifier la date et générer le PDF

---

## 🎨 Modèles Eloquent

### Relations Principales

```php
// Document Model
public function client() { return $this->belongsTo(Client::class); }
public function company() { return $this->belongsTo(Company::class); }
public function items() { return $this->hasMany(DocumentItem::class); }
public function relatedDocument() { return $this->belongsTo(Document::class, 'related_document_id'); }

// Client Model
public function documents() { return $this->hasMany(Document::class); }

// Product Model
public function documentItems() { return $this->hasMany(DocumentItem::class); }

// DocumentItem Model
public function document() { return $this->belongsTo(Document::class); }
public function product() { return $this->belongsTo(Product::class); }
```

---

## 🔢 Génération Automatique des Numéros

### Format selon le type :

- **Proforma** : `0010/2026/ITS`
- **Définitive** : `0010/01/2026/ITS`
- **Bordereau** : `BL-0010/2026`
- **Devis** : `DEV-0010/2026`

### Logique :

```php
class DocumentNumberGenerator
{
    public function generate($type, $date)
    {
        $year = date('Y', strtotime($date));
        $month = date('m', strtotime($date));
        
        // Compter les documents du même type pour cette année
        $count = Document::where('document_type', $type)
            ->whereYear('document_date', $year)
            ->count() + 1;
        
        $number = str_pad($count, 4, '0', STR_PAD_LEFT);
        
        switch($type) {
            case 'proforma':
                return "{$number}/{$year}/ITS";
            case 'definitive':
                return "{$number}/{$month}/{$year}/ITS";
            case 'bordereau':
                return "BL-{$number}/{$year}";
            case 'devis':
                return "DEV-{$number}/{$year}";
        }
    }
}
```

---

## 📄 Génération de PDF

### Bibliothèque : DomPDF

```bash
composer require barryvdh/laravel-dompdf
```

### Service PDFGenerator

```php
class PDFGenerator
{
    public function generate(Document $document)
    {
        $template = "pdf.{$document->document_type}";
        
        $pdf = PDF::loadView($template, [
            'document' => $document,
            'company' => $document->company,
            'client' => $document->client,
            'items' => $document->items
        ]);
        
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf;
    }
}
```

---

## 🎨 Templates PDF (Blade)

### Structure commune pour tous les templates :

```html
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $document->document_number }}</title>
    <style>
        /* Styles CSS inline pour PDF */
        body { font-family: Arial, sans-serif; }
        .header { /* Style en-tête */ }
        .table { /* Style tableau */ }
        /* ... */
    </style>
</head>
<body>
    <!-- En-tête avec logo et infos entreprise -->
    <div class="header">
        <img src="{{ $company->logo }}" alt="Logo">
        <h1>{{ $company->name }}</h1>
        <p>{{ $company->email }} / {{ $company->phone1 }}</p>
        <p>N°RCCM: {{ $company->rccm }} IFU: {{ $company->ifu }}</p>
    </div>
    
    <!-- Date et numéro -->
    <p>OUAGADOUGOU LE {{ $document->document_date_formatted }}</p>
    <h2>FACTURE PROFORMA N°{{ $document->document_number }}</h2>
    
    <!-- Client -->
    <p>Doit : {{ $client->name }}</p>
    
    <!-- Tableau produits -->
    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Désignation</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Prix Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $index => $item)
            <tr>
                <td>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->unit_price, 0, ',', ' ') }}</td>
                <td>{{ number_format($item->total, 0, ',', ' ') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">TOTAL</td>
                <td>{{ number_format($document->total, 0, ',', ' ') }} Fcfa</td>
            </tr>
        </tfoot>
    </table>
    
    <!-- Montant en lettres -->
    <p>Arrêté la présente facture à la somme de : {{ $document->total_in_words }} F CFA.</p>
    
    <!-- Signature -->
    <div class="signature">
        <p>Le responsable de développement</p>
        <p>{{ $company->manager_name }}</p>
    </div>
</body>
</html>
```

---

## 🚀 Fonctionnalités Clés

### 1. Dashboard
- Vue d'ensemble : nombre de factures, montants
- Graphiques : factures par mois, clients top
- Dernières factures créées

### 2. Gestion Clients
- CRUD complet
- Recherche et filtres
- Historique des documents par client

### 3. Gestion Produits
- CRUD complet
- Catalogue de produits
- Prix unitaires

### 4. Gestion Documents
- Création multi-types
- Édition avant génération PDF
- Conversion Proforma → Définitive
- Duplication de documents
- Statuts (brouillon, envoyé, payé, annulé)
- Recherche avancée (par client, date, numéro, montant)

### 5. Génération PDF
- Téléchargement direct
- Aperçu avant téléchargement
- Envoi par email
- Stockage des PDF générés

---

## 🔐 Sécurité

### Authentication
- Laravel Breeze ou Jetstream
- Rôles : Admin, User
- Permissions par rôle

### Validation
- Form Requests pour toutes les données
- Validation côté serveur obligatoire
- Sanitization des entrées

---

## 📊 Améliorations Futures

1. **Multi-entreprises** : Gérer plusieurs entreprises
2. **Multi-devises** : Support XOF, EUR, USD
3. **Taxes/TVA** : Calcul automatique de la TVA
4. **Paiements** : Suivi des paiements, relances
5. **Export Excel** : Liste des factures
6. **API** : API REST pour intégrations
7. **Notifications** : Email automatique au client
8. **Statistiques avancées** : CA, bénéfices, tendances
9. **Templates personnalisables** : Choix de templates PDF
10. **Multi-langues** : FR, EN

---

## 📝 Commandes Laravel Utiles

```bash
# Installation Laravel
composer create-project laravel/laravel facture-app

# Migrations
php artisan migrate
php artisan migrate:fresh --seed

# Créer un contrôleur
php artisan make:controller DocumentController --resource

# Créer un modèle avec migration
php artisan make:model Document -m

# Créer une Request
php artisan make:request StoreDocumentRequest

# Lancer le serveur
php artisan serve

# Générer les clés
php artisan key:generate

# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 🎯 Plan d'Implémentation Étape par Étape

### Phase 1 : Setup (Jour 1)
1. ✅ Installer Laravel
2. ✅ Configurer la base de données
3. ✅ Créer les migrations
4. ✅ Créer les modèles
5. ✅ Créer les seeders

### Phase 2 : Backend (Jours 2-3)
1. ✅ Contrôleurs CRUD
2. ✅ Routes
3. ✅ Form Requests
4. ✅ Service de génération de numéros
5. ✅ Service de génération PDF

### Phase 3 : Frontend (Jours 4-5)
1. ✅ Layout principal
2. ✅ Dashboard
3. ✅ Pages CRUD (clients, produits)
4. ✅ Formulaire de création de documents
5. ✅ Templates PDF

### Phase 4 : Finitions (Jour 6)
1. ✅ Tests
2. ✅ Corrections bugs
3. ✅ Optimisations
4. ✅ Documentation

---

## 💡 Conseils pour Claude Code

### Commandes à utiliser :
```bash
# Créer l'ensemble du projet
claude code create laravel project facture-app

# Générer les migrations
claude code generate migrations for facture system

# Créer les contrôleurs
claude code create controllers for CRUD operations

# Générer les vues Blade
claude code create blade views for document management
```

### Prompts efficaces :
- "Crée la migration pour la table documents avec tous les champs nécessaires"
- "Génère le contrôleur DocumentController avec méthodes CRUD complètes"
- "Crée la vue Blade pour le formulaire de création de facture proforma"
- "Implémente le service de génération de numéros de facture"

---

## 📞 Support

Pour toute question, n'hésitez pas à demander à Claude Code de :
- Expliquer une partie du code
- Debugger un problème
- Ajouter une fonctionnalité
- Optimiser une requête

---

**Prochaine étape** : Je vais maintenant créer tous les fichiers de démarrage ! 🚀
