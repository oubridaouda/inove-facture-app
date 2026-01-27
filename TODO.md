# 📝 TODO - Tâches à Accomplir

## 🎯 Phase 1 : Backend (✅ TERMINÉ)

- [x] Créer les migrations de base de données
- [x] Créer les modèles Eloquent
- [x] Créer les contrôleurs CRUD
- [x] Implémenter le service de génération de numéros
- [x] Implémenter le service de génération de PDF
- [x] Créer les routes web
- [x] Créer les seeders pour données de test
- [x] Créer les templates PDF (Proforma, Définitive, Devis, Bordereau)

## 🎨 Phase 2 : Frontend (🔲 À FAIRE)

### Layout et Navigation
- [ ] Créer le layout principal (`layouts/app.blade.php`)
- [ ] Ajouter la navigation (sidebar ou navbar)
- [ ] Créer le footer
- [ ] Implémenter le système de notifications/flash messages
- [ ] Ajouter les liens de déconnexion

### Dashboard
- [ ] Créer la vue dashboard (`dashboard/index.blade.php`)
- [ ] Afficher les statistiques principales
- [ ] Créer les graphiques de revenus (Chart.js ou ApexCharts)
- [ ] Afficher les documents récents
- [ ] Afficher les top clients
- [ ] Ajouter des widgets informatifs

### Gestion des Clients
- [ ] Vue liste des clients (`clients/index.blade.php`)
  - [ ] Tableau avec pagination
  - [ ] Barre de recherche
  - [ ] Boutons d'action (Voir, Modifier, Supprimer)
- [ ] Vue création client (`clients/create.blade.php`)
  - [ ] Formulaire complet
  - [ ] Validation frontend
- [ ] Vue modification client (`clients/edit.blade.php`)
- [ ] Vue détails client (`clients/show.blade.php`)
  - [ ] Informations client
  - [ ] Historique des documents
  - [ ] Statistiques du client

### Gestion des Produits
- [ ] Vue liste des produits (`products/index.blade.php`)
  - [ ] Tableau avec pagination
  - [ ] Filtre actif/inactif
  - [ ] Barre de recherche
  - [ ] Toggle actif/inactif rapide
- [ ] Vue création produit (`products/create.blade.php`)
- [ ] Vue modification produit (`products/edit.blade.php`)
- [ ] Vue détails produit (`products/show.blade.php`)

### Gestion des Documents
- [ ] Vue liste des documents (`documents/index.blade.php`)
  - [ ] Tableau avec pagination
  - [ ] Filtres (type, statut, client, date)
  - [ ] Barre de recherche par numéro
  - [ ] Actions rapides (Download, Preview, Duplicate)
  - [ ] Badges de statut colorés
- [ ] Vue création document (`documents/create.blade.php`)
  - [ ] Sélection du type de document
  - [ ] Sélection client (avec autocomplete)
  - [ ] Sélection date
  - [ ] Ajout dynamique de lignes de produits
  - [ ] Calcul automatique des totaux
  - [ ] Preview des montants
- [ ] Vue modification document (`documents/edit.blade.php`)
  - [ ] Similaire à la création
  - [ ] Pré-remplir les champs existants
- [ ] Vue détails document (`documents/show.blade.php`)
  - [ ] Affichage complet du document
  - [ ] Bouton télécharger PDF
  - [ ] Bouton prévisualiser PDF
  - [ ] Bouton convertir (si proforma)
  - [ ] Bouton dupliquer
  - [ ] Changement de statut
  - [ ] Informations de traçabilité

### Composants Réutilisables
- [ ] Composant de sélection de produit avec autocomplete
- [ ] Composant de ligne de produit dynamique
- [ ] Composant de filtre de date
- [ ] Composant de badge de statut
- [ ] Composant de modal de confirmation
- [ ] Composant de loader/spinner

## 🔧 Phase 3 : Fonctionnalités Avancées (🔲 À FAIRE)

### Email
- [ ] Configurer le système d'envoi d'emails
- [ ] Créer le template email pour facture
- [ ] Implémenter l'envoi de facture par email
- [ ] Ajouter un historique d'envois
- [ ] Notification d'envoi réussi/échoué

### Paiements
- [ ] Ajouter une table `payments`
- [ ] Créer le modèle Payment
- [ ] Interface d'enregistrement des paiements
- [ ] Lien paiement → document
- [ ] Calcul automatique du solde
- [ ] Marquer document comme "Payé" automatiquement

### Relances
- [ ] Système de détection de factures en retard
- [ ] Génération automatique de relances
- [ ] Envoi automatique de relances par email
- [ ] Historique des relances

### Rapports et Exports
- [ ] Export Excel de la liste des documents
- [ ] Export PDF de rapports mensuels
- [ ] Graphique d'évolution du CA
- [ ] Rapport par client
- [ ] Rapport par produit

### API
- [ ] Créer les endpoints API REST
- [ ] Documentation API (Swagger/OpenAPI)
- [ ] Authentification API (Sanctum)
- [ ] Rate limiting

## 🎯 Phase 4 : Améliorations (🔲 À FAIRE)

### Multi-entreprises
- [ ] Permettre la gestion de plusieurs entreprises
- [ ] Système de switch entre entreprises
- [ ] Isolation des données par entreprise

### Multi-devises
- [ ] Support de plusieurs devises (XOF, EUR, USD)
- [ ] Taux de change automatiques
- [ ] Conversion dans les rapports

### TVA
- [ ] Ajouter champ TVA dans produits
- [ ] Calcul automatique de la TVA
- [ ] Affichage HT/TTC dans documents

### Personnalisation
- [ ] Éditeur de templates PDF en ligne
- [ ] Upload de logos personnalisés
- [ ] Choix de couleurs pour les templates
- [ ] Personnalisation des textes (footer, etc.)

### Multi-langues
- [ ] Traductions FR
- [ ] Traductions EN
- [ ] Sélecteur de langue
- [ ] Templates PDF multilingues

### Autres
- [ ] Mode sombre
- [ ] Notifications en temps réel
- [ ] Dashboard widgets personnalisables
- [ ] Import/Export de données
- [ ] Audit trail complet
- [ ] Système de commentaires sur documents
- [ ] Pièces jointes sur documents
- [ ] Signature électronique

## 🧪 Phase 5 : Tests et Qualité (🔲 À FAIRE)

### Tests
- [ ] Tests unitaires des modèles
- [ ] Tests unitaires des services
- [ ] Tests d'intégration des contrôleurs
- [ ] Tests de génération PDF
- [ ] Tests de calculs (montants, conversions)
- [ ] Tests end-to-end (Dusk)

### Qualité du Code
- [ ] Configuration de PHPStan (niveau 5+)
- [ ] Configuration de PHP CS Fixer
- [ ] Configuration de Larastan
- [ ] Documentation du code (PHPDoc)
- [ ] Configuration CI/CD

### Performance
- [ ] Optimisation des requêtes N+1
- [ ] Mise en cache des données statiques
- [ ] Lazy loading des relations
- [ ] Indexation des colonnes importantes
- [ ] Compression des assets

## 📚 Phase 6 : Documentation (🔲 À FAIRE)

- [ ] Documentation utilisateur complète
- [ ] Guide d'administration
- [ ] Vidéos tutoriels
- [ ] FAQ
- [ ] Documentation API
- [ ] Guide de contribution

## 🐛 Bugs Connus

Aucun bug connu pour le moment.

## 💡 Idées pour le Futur

- [ ] Application mobile (Flutter)
- [ ] Intégration avec systèmes comptables
- [ ] Signature électronique avancée
- [ ] Tableau de bord temps réel avec WebSockets
- [ ] OCR pour extraction de données depuis documents scannés
- [ ] IA pour suggestions de produits
- [ ] Prédiction de CA avec Machine Learning

## 📝 Notes

### Priorités Immédiates
1. Créer les vues frontend de base (Phase 2)
2. Tester la génération de PDF en conditions réelles
3. Implémenter l'envoi d'emails

### Prochaines Étapes Recommandées
1. Commencer par le dashboard et le layout
2. Puis les vues de gestion des documents
3. Ensuite les vues clients et produits
4. Tester intensivement
5. Déployer en production

---

**Dernière mise à jour** : Janvier 2026

**Utiliser avec Claude Code** : 
```
"Claude, peux-tu m'aider à créer la vue dashboard/index.blade.php avec les statistiques ?"
```
