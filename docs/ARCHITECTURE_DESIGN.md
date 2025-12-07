# 📐 Architecture & Design - Senrecolte

## 🎯 Vue d'ensemble

Plateforme e-commerce pour produits agricoles locaux avec **deux applications Laravel** partageant la même base de données MySQL.

```
┌─────────────────────────────────────────────────────────────┐
│                      SENRECOLTE PLATFORM                    │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌──────────────┐         ┌──────────────┐                  │
│  │   PUBLIC     │         │    ADMIN     │                  │
│  │  (Port 8000) │         │  (Port 8001) │                  │
│  │              │         │              │                  │
│  │ - Clients    │         │ - Dashboard  │                  │
│  │ - Producteurs│         │ - Gestion    │                  │
│  │ - Catalogue  │         │ - Approbation│                  │
│  │ - Commandes  │         │ - Analytics  │                  │
│  │ - API REST   │         │              │                  │
│  └──────┬───────┘         └──────┬───────┘                  │
│         │                        │                          │
│         └──────────┬─────────────┘                          │
│                    │                                        │
│         ┌──────────▼──────────┐                             │
│         │   MySQL Database    │                             │
│         │   (senrecolte)      │                             │
│         └─────────────────────┘                             │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 🏗️ Architecture technique

### Structure

```
senrecolte/
├── Public/          # Application publique (Port 8000)
│   ├── app/Http/Controllers/Public/    # Contrôleurs
│   ├── app/Http/Controllers/Api/V1/    # API REST
│   ├── routes/web.php                   # Routes web
│   └── routes/api.php                  # Routes API
│
├── Admin/          # Application admin (Port 8001)
│   ├── app/Http/Controllers/Admin/     # Contrôleurs
│   ├── database/migrations/             # Migrations centralisées
│   └── routes/web.php                   # Routes admin
│
└── docs/          # Documentation
```

### Principes

- **Séparation** : Public et Admin sont des projets Laravel indépendants
- **Base de données partagée** : Même MySQL pour les deux applications
- **Migrations centralisées** : Toutes dans `Admin/database/migrations/`
- **API REST** : Exposée depuis Public sous `/api/v1/*`

---

## 📱 Applications

### Public (Port 8000)

**Routes principales** :
- `/` : Accueil
- `/catalogue` : Catalogue produits
- `/produit/{slug}` : Détail produit
- `/panier` : Panier
- `/connexion`, `/inscription` : Authentification
- `/client/dashboard` : Espace client
- `/producteur/dashboard` : Espace producteur
- `/api/v1/*` : API REST

**Contrôleurs** : `HomeController`, `ProductController`, `AuthController`, `OrderController`, `CustomerController`, `ProducerController`

### Admin (Port 8001)

**Routes principales** :
- `/admin/dashboard` : Dashboard
- `/admin/products` : Gestion produits (approbation/rejet/modification/suppression)
- `/admin/producers` : CRUD producteurs
- `/admin/customers` : CRUD clients
- `/admin/orders` : Gestion commandes
- `/admin/categories` : CRUD catégories
- `/admin/admins` : CRUD administrateurs (super admin)
- `/admin/settings` : Paramètres
- `/admin/login-logs` : Logs de connexion (super admin)
- `/admin/logs` : Logs généraux des actions admin (super admin)
- `/mot-de-passe-oublie` : Réinitialisation mot de passe admin

**Contrôleurs** : `DashboardController`, `ProductController`, `ProducerController`, `CustomerController`, `OrderController`, `CategoryController`, `AdminController`, `AdminLogController`, `LoginLogController`, `PasswordResetController`

**Middleware** : `auth`, `role:admin`, `superadmin`

**Services** : `AdminLogService` (logging automatique des actions)

---

## 🗄️ Modèles de données

### Schéma principal

```
users (admin, producer, customer)
  ├── products (via producer_id)
  ├── orders (via client_id)
  ├── producer_profiles
  └── admin_action_logs (via admin_id)

products
  ├── category (via category_id)
  └── order_items

orders
  ├── client (via client_id)
  └── order_items
      └── product

admin_action_logs
  └── admin (via admin_id)

login_logs
  └── user (via user_id)

settings
```

### Modèles clés

**User** :
- Rôles : `admin`, `producer`, `customer`
- Champs : `is_super_admin` (pour super admin uniquement)
- Relations : `hasMany(Product)`, `hasMany(Order)`, `hasOne(ProducerProfile)`

**Product** :
- Statuts : `pending`, `published`, `rejected`
- Champs : `is_approved`, `is_active`, `pending_data`, `has_pending_changes`, `modification_rejected`
- Workflow : Producteur crée → Admin approuve/rejette → Publication

**Order** :
- Statuts : `new`, `confirmed`, `preparing`, `delivered`, `cancelled`
- Support commandes sans authentification : `client_id` peut être `null`

**AdminActionLog** :
- Logs de toutes les actions admin (CRUD produits, clients, commandes, etc.)
- Champs : `admin_id`, `admin_name`, `action_type`, `resource_type`, `ip_address`, `location`, `user_agent`
- Accessible uniquement par super admin

**LoginLog** :
- Logs de connexion avec IP, localisation, user agent
- Accessible uniquement par super admin

---

## 🔌 API REST

**Base URL** : `http://localhost:8000/api/v1`

**Authentification** : Laravel Sanctum (Bearer Token)

### Endpoints principaux

| Endpoint | Méthode | Description | Auth |
|----------|---------|-------------|------|
| `/auth/register` | POST | Inscription | ❌ |
| `/auth/login` | POST | Connexion | ❌ |
| `/auth/logout` | POST | Déconnexion | ✅ |
| `/products` | GET | Liste produits | ❌ |
| `/products/{id}` | GET | Détail produit | ❌ |
| `/categories` | GET | Liste catégories | ❌ |
| `/cart` | POST | Créer panier | ✅ |
| `/orders` | POST | Créer commande | ✅ |
| `/producer/products` | * | CRUD produits | ✅ Producer |
| `/admin/products/{id}/approve` | POST | Approuver produit | ✅ Admin |

**Format réponse** :
```json
{
  "status": "success|error",
  "message": "Message",
  "data": { }
}
```

---

## 🎨 Design System

### Couleurs

**Public** :
- Primary : `#16a34a` (Vert)
- Secondary : `#f59e0b` (Orange)
- Background : `#ffffff`
- Text : `#1f2937`

**Admin** :
- Primary : `#2563eb` (Bleu)
- Sidebar : `#1e293b`
- Background : `#f8fafc`

### Typographie

- Police : Inter, Poppins (Google Fonts)
- Hiérarchie : `h1` (40px), `h2` (32px), `h3` (24px), `body` (16px)

### Principes

- **Mobile-first** : Interface publique
- **Desktop-first** : Interface admin
- **Pas de dégradés** : Couleurs unies uniquement
- **Animations** : Transitions 200-300ms

---

## 🔄 Flux principaux

### Création produit
```
Producteur → Formulaire → Product::create(is_approved=false)
→ Notification Admin → Admin approuve → Produit visible
```

### Commande
```
Client → Panier → Checkout → Order::create(status='new')
→ Notification Producteur → Confirme/Rejette → Statut mis à jour
```

### Authentification API
```
POST /api/v1/auth/login → Validation → User::createToken()
→ Retourne { token, user } → Client utilise token dans headers
```

---

## 🔒 Sécurité

- **Web** : Sessions Laravel + CSRF
- **API** : Laravel Sanctum (tokens)
- **Mots de passe** : Hash bcrypt, validation forte (8+ caractères, majuscules, minuscules, chiffres, symboles)
- **Validation** : FormRequests + messages FR
- **Logs** : 
  - `LoginLog` : Toutes les tentatives de connexion (IP, localisation, user agent)
  - `AdminActionLog` : Toutes les actions admin (CRUD, approbations, rejets)
- **Middleware** : `auth`, `role:admin`, `role:producer`, `superadmin`
- **Protection** :
  - ✅ Mass assignment protégé (`$fillable`)
  - ✅ SQL injection protégée (Eloquent ORM)
  - ✅ XSS protégé (Blade échappe automatiquement)
  - ✅ CSRF protection activée
  - ✅ Requêtes LIKE sécurisées
- **Réinitialisation mot de passe** : Support pour admin avec email de confirmation

---

## 🛠️ Technologies

| Technologie | Version | Usage |
|------------|---------|-------|
| PHP | >= 8.2 | Langage |
| Laravel | 12.0 | Framework |
| MySQL | 8.0 | Base de données |
| Laravel Sanctum | 4.2 | Auth API |
| Livewire | 3.7 | Composants interactifs |
| Tailwind CSS | 3.x | CSS Framework |

---

## 🚀 Déploiement

### Configuration

**Public** : Port 80 (Nginx)  
**Admin** : Port 8001 (Nginx)  
**Base de données** : MySQL partagée

### Variables d'environnement

**Public/.env** :
```env
APP_URL=https://senrecolte.com
DB_DATABASE=senrecolte
SANCTUM_STATEFUL_DOMAINS=senrecolte.com
```

**Admin/.env** :
```env
APP_URL=https://admin.senrecolte.com
DB_DATABASE=senrecolte
```

### Commandes

```bash
# Migrations (depuis Admin)
php artisan migrate --force

# Optimisations
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 📝 Notes importantes

- **Numéros téléphone** : Format `+221XXXXXXXXX` (normalisation automatique via `PhoneHelper`)
- **Images** : Stockage `storage/app/public/`, format JSON array, URLs normalisées entre Admin et Public
- **Notifications** : Email via PHPMailer (Public), notifications Laravel (Admin)
- **Approbation produits** : 
  - Workflow : Producteur crée → Admin approuve/rejette → Publication
  - Modifications : Producteur modifie → Admin approuve/rejette → `modification_rejected` flag
- **Commandes** : Support commandes sans authentification (client_id peut être null)
- **Logs** : 
  - Tous les logs accessibles uniquement par super admin
  - Logs incluent : IP, localisation, user agent, date/heure, changements détaillés
- **Tables supprimées** : `admin_actions` (remplacée par `admin_action_logs`), `carts` (non utilisée)

---

**Version** : 1.1  
**Dernière mise à jour** : Décembre 2025  
**Auteur** : Équipe Senrecolte
