# 📄 Plateforme de Génération de Factures Laravel

![Laravel](https://img.shields.io/badge/Laravel-10/11-red?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue?style=flat-square&logo=php)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

Une plateforme complète de génération de factures, devis et bordereaux de livraison développée avec Laravel.

## ✨ Fonctionnalités

### 📋 Gestion de Documents
- ✅ **Factures Proforma** - Devis préliminaires avec numérotation automatique
- ✅ **Factures Définitives** - Factures finales avec conversion depuis proforma
- ✅ **Devis** - Propositions commerciales
- ✅ **Bordereaux de Livraison** - Bons de livraison

### 🎨 Génération de PDF
- Templates professionnels fidèles à vos modèles
- Génération automatique de numéros de documents
- Conversion de montants en lettres (français)
- Téléchargement et prévisualisation PDF
- Stockage des PDF générés

### 👥 Gestion
- **Clients** : CRUD complet, historique des documents
- **Produits** : Catalogue avec prix unitaires
- **Entreprises** : Informations société, RCCM, IFU, logo
- **Utilisateurs** : Authentification et gestion des rôles

### 📊 Dashboard
- Statistiques en temps réel
- Graphiques de revenus mensuels
- Top clients par montant
- Aperçu des documents récents

## 📸 Aperçu

Exemples de documents générés :

### Facture Proforma
![Facture Proforma](docs/preview-proforma.png)

### Bordereau de Livraison
![Bordereau](docs/preview-bordereau.png)

## 🚀 Installation Rapide

```bash
# 1. Cloner ou créer le projet
composer create-project laravel/laravel facture-app
cd facture-app

# 2. Installer les dépendances
composer require barryvdh/laravel-dompdf
composer require laravel/breeze --dev
php artisan breeze:install blade

# 3. Configurer la base de données dans .env
DB_DATABASE=facture_db
DB_USERNAME=root
DB_PASSWORD=your_password

# 4. Copier les fichiers du projet (voir INSTALLATION.md)

# 5. Exécuter les migrations
php artisan migrate --seed

# 6. Lancer le serveur
php artisan serve
```

👉 **Guide d'installation détaillé** : [INSTALLATION.md](INSTALLATION.md)

## 📚 Documentation

- 📖 **[Guide d'Architecture](GUIDE_ARCHITECTURE.md)** - Architecture complète du projet
- 🔧 **[Guide d'Installation](INSTALLATION.md)** - Installation étape par étape
- 💻 **[Utilisation avec Claude Code](GUIDE_ARCHITECTURE.md#conseils-pour-claude-code)** - Commandes et prompts utiles

## 🏗️ Architecture

### Base de Données

```
companies (entreprises)
├── clients
│   └── documents (factures, devis, bordereaux)
│       └── document_items (lignes de produits)
└── products (catalogue produits)
```

### Services Principaux

- **`DocumentNumberGenerator`** - Génération automatique des numéros de documents
- **`PDFGenerator`** - Génération et gestion des PDF

### Technologies

- **Backend** : Laravel 10/11
- **PDF** : DomPDF
- **Auth** : Laravel Breeze
- **Frontend** : Blade + Tailwind/Bootstrap
- **Base de données** : MySQL/MariaDB

## 🎯 Utilisation

### Créer une Facture Proforma

1. Aller sur "Documents" > "Créer un document"
2. Sélectionner le type "Facture Proforma"
3. Choisir un client
4. Ajouter des produits
5. Générer le PDF

### Convertir en Facture Définitive

1. Ouvrir une facture proforma
2. Cliquer sur "Convertir en définitive"
3. Le système crée automatiquement la facture définitive avec un nouveau numéro

### Personnaliser les Templates

Les templates PDF sont dans `resources/views/pdf/` :
- `proforma.blade.php`
- `definitive.blade.php`
- `devis.blade.php`
- `bordereau.blade.php`

Modifiez les CSS et le HTML selon vos besoins.

## 🔐 Connexion par Défaut

Après installation :
- **Email** : `admin@inovetechservice.com`
- **Mot de passe** : `password`

⚠️ **Changez ces identifiants en production !**

## 🛠️ Développement avec Claude Code

Ce projet est conçu pour être facilement étendu avec l'aide de Claude Code.

### Exemples de Commandes

```bash
# Créer les vues frontend
"Claude, crée la vue index.blade.php pour afficher la liste des clients avec pagination"

# Ajouter une fonctionnalité
"Claude, ajoute la fonctionnalité d'envoi de facture par email"

# Déboguer
"Claude, pourquoi j'ai une erreur 'Class not found' pour DocumentController ?"

# Optimiser
"Claude, optimise les requêtes dans le DashboardController pour réduire les N+1"
```

## 📋 Roadmap

### ✅ Phase 1 - MVP (Terminé)
- [x] Structure de base Laravel
- [x] Modèles et migrations
- [x] Contrôleurs CRUD
- [x] Génération de PDF
- [x] Templates pour tous les types de documents
- [x] Système de numérotation automatique

### 🔲 Phase 2 - Interface Utilisateur (En cours)
- [ ] Vues Blade pour le dashboard
- [ ] Formulaires de création/édition
- [ ] Interface de gestion des clients
- [ ] Interface de gestion des produits
- [ ] Liste et filtres de documents

### 🔲 Phase 3 - Fonctionnalités Avancées
- [ ] Envoi de factures par email
- [ ] Gestion des paiements
- [ ] Relances automatiques
- [ ] Export Excel
- [ ] Statistiques avancées
- [ ] API REST

### 🔲 Phase 4 - Améliorations
- [ ] Multi-entreprises
- [ ] Multi-devises
- [ ] Calcul automatique de TVA
- [ ] Templates personnalisables
- [ ] Multi-langues (FR, EN)

## 🤝 Contribution

Les contributions sont les bienvenues ! Voici comment contribuer :

1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 🐛 Signaler un Bug

Si vous trouvez un bug, ouvrez une issue avec :
- Description détaillée du problème
- Étapes pour reproduire
- Comportement attendu vs réel
- Captures d'écran si applicable

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 👨‍💻 Auteur

**Inove Tech Service**
- Email : oubridaouda@gmail.com
- Téléphone : 77-54-95-28 / 62-77-38-63

## 🙏 Remerciements

- [Laravel](https://laravel.com) - Le framework PHP
- [DomPDF](https://github.com/barryvdh/laravel-dompdf) - Génération de PDF
- [Claude AI](https://claude.ai) - Assistance au développement
- [Anthropic](https://anthropic.com) - Claude Code

## 📞 Support

Pour toute question ou assistance :
1. Consultez la [documentation](GUIDE_ARCHITECTURE.md)
2. Ouvrez une issue sur GitHub
3. Contactez-nous par email

---

**⭐ Si ce projet vous a été utile, n'oubliez pas de lui donner une étoile !**

## 🔗 Liens Utiles

- [Documentation Laravel](https://laravel.com/docs)
- [Documentation DomPDF](https://github.com/barryvdh/laravel-dompdf)
- [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze)
- [Tailwind CSS](https://tailwindcss.com)

---

Made with ❤️ by **Inove Tech Service** | Powered by **Laravel** & **Claude AI**
