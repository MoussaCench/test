# Structure du projet Senrecolte

## Vue d'ensemble

Le projet est organisé en deux applications Laravel distinctes partageant la même base de données :

```
senrecolte/
├── Public/          # Application publique (clients)
├── Admin/          # Application admin (gestion)
└── docs/           # Documentation
```

## Structure Public

```
Public/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Public/        # Contrôleurs publics
│   │   │   └── Api/           # Contrôleurs API
│   │   └── Livewire/
│   │       └── Public/        # Composants Livewire publics
│   └── Models/                 # Modèles Eloquent
├── database/
│   └── migrations/            # Migrations (non utilisées, centralisées dans Admin)
├── resources/
│   ├── views/
│   │   ├── public/            # Vues Blade publiques
│   │   │   ├── layouts/       # Layouts
│   │   │   └── components/   # Composants réutilisables
│   │   └── livewire/
│   │       └── public/        # Vues Livewire publiques
│   ├── css/
│   │   └── app.css           # Styles Tailwind
│   └── js/
│       ├── app.js
│       └── bootstrap.js
├── routes/
│   ├── web.php                # Routes web publiques
│   └── api.php                # Routes API REST
├── tailwind.config.js
├── vite.config.js
└── package.json
```

## Structure Admin

```
Admin/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Admin/        # Contrôleurs admin
│   │   └── Livewire/
│   │       └── Admin/        # Composants Livewire admin
│   └── Models/               # Modèles Eloquent
├── database/
│   ├── migrations/           # Migrations (centralisées ici)
│   └── seeders/              # Seeders
├── resources/
│   ├── views/
│   │   ├── admin/            # Vues Blade admin
│   │   │   ├── layouts/     # Layouts
│   │   │   └── components/  # Composants réutilisables
│   │   └── livewire/
│   │       └── admin/        # Vues Livewire admin
│   ├── css/
│   │   └── app.css          # Styles Tailwind
│   └── js/
│       ├── app.js
│       └── bootstrap.js
├── routes/
│   └── web.php               # Routes web admin
├── tailwind.config.js
├── vite.config.js
└── package.json
```

## Base de données

### Tables principales

- **users** : Utilisateurs (admin, producteurs, clients)
- **categories** : Catégories de produits
- **producers** : Producteurs
- **products** : Produits
- **orders** : Commandes
- **order_items** : Items de commande
- **admin_action_logs** : Logs des actions admin (super admin uniquement)
- **login_logs** : Logs de connexion (super admin uniquement)
- **settings** : Paramètres de l'application
- **producer_profiles** : Profils détaillés des producteurs

### Tables supprimées (nettoyage 2025-12-05)

- ~~**admin_actions**~~ : Remplacée par `admin_action_logs`
- ~~**carts**~~ : Non utilisée (panier géré via session dans Public)

### Relations

- `Product` belongsTo `Category`
- `Product` belongsTo `Producer` (via `producer_id`)
- `Order` belongsTo `User` (via `client_id`, optionnel - peut être null)
- `Order` hasMany `OrderItem`
- `OrderItem` belongsTo `Product`
- `AdminActionLog` belongsTo `User` (via `admin_id`)
- `LoginLog` belongsTo `User` (via `user_id`)
- `User` hasOne `ProducerProfile`

## Flux de données

### Public → Admin
- Les deux applications partagent la même base de données
- Les migrations sont exécutées depuis Admin uniquement
- Public lit directement depuis la DB via Eloquent

### API
- L'API est exposée depuis Public sous `/api/*`
- Utilise Laravel Sanctum pour l'authentification
- Consommable par une future app mobile Flutter

## Composants Livewire

### Public
- `ProductList` : Liste des produits avec filtres
- `ProductDetail` : Détail d'un produit
- `Cart` : Panier (à implémenter)

### Admin
- `Dashboard` : Tableau de bord avec statistiques
- `ProductList` : Gestion des produits (approbation/rejet)
- `ProducerList` : Gestion des producteurs (à implémenter)
- `OrderList` : Gestion des commandes (à implémenter)

## Routes principales

### Public
- `/` : Accueil
- `/catalogue` : Liste des produits
- `/produit/{slug}` : Détail produit
- `/panier` : Panier

### Admin
- `/admin/dashboard` : Dashboard
- `/admin/products` : Gestion produits
- `/admin/producers` : Gestion producteurs
- `/admin/orders` : Gestion commandes
- `/admin/categories` : Gestion catégories

### API
- `GET /api/products` : Liste produits
- `GET /api/products/{slug}` : Détail produit
- `GET /api/categories` : Liste catégories
- `GET /api/categories/{id}` : Détail catégorie

## Sécurité

- **Admin** : Protégé par middleware `auth`, `role:admin`, `superadmin`
- **API** : Authentification via Sanctum (tokens)
- **Public** : Routes publiques, auth optionnelle pour panier et commandes
- **Logs** : Accessibles uniquement par super admin
- **Protection** :
  - Mass assignment (`$fillable`)
  - SQL injection (Eloquent ORM)
  - XSS (Blade échappement)
  - CSRF (middleware Laravel)
  - Validation des entrées (FormRequests)

## Services et Helpers

### Admin
- `AdminLogService` : Service de logging automatique des actions admin
- `PhoneHelper` : Normalisation des numéros de téléphone

### Public
- `PhoneHelper` : Normalisation des numéros de téléphone
- `CategoryIconHelper` : Génération d'icônes SVG pour les catégories
- `PHPMailerService` : Service d'envoi d'emails

## Fonctionnalités récentes (Décembre 2025)

✅ **Système de logs généraux** :
- Logs de toutes les actions admin (CRUD produits, clients, commandes, catégories, admins)
- Informations complètes : admin, action, ressource, IP, localisation, user agent, changements
- Accessible uniquement par super admin

✅ **Réinitialisation mot de passe admin** :
- Lien "Mot de passe oublié" sur la page de connexion
- Email de confirmation avec lien de réinitialisation
- Validation forte des nouveaux mots de passe

✅ **Commandes sans authentification** :
- Possibilité de commander sans compte
- Message d'encouragement à créer un compte
- `client_id` peut être null dans les commandes

✅ **Gestion produits améliorée** :
- Distinction entre "Rejeté" (ajout) et "Modif rejetée" (modification)
- Flag `modification_rejected` pour identifier les modifications rejetées
- Produits avec modifications rejetées restent visibles dans le catalogue

✅ **Nettoyage et sécurité** :
- Suppression des fichiers et tables inutiles
- Audit de sécurité complet
- Amélioration des requêtes LIKE pour plus de sécurité







