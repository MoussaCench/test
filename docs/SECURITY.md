# 🔒 Guide de Sécurité - Senrecolte

## Vue d'ensemble

Ce document décrit les mesures de sécurité implémentées dans la plateforme Senrecolte et les bonnes pratiques à suivre.

## 🔐 Authentification

### Web (Sessions Laravel)

- **Sessions** : Stockées en base de données ou fichiers
- **CSRF Protection** : Activée par défaut sur tous les formulaires
- **Middleware** : `auth`, `role:admin`, `role:producer`, `superadmin`
- **Timeout** : Configuration dans `config/session.php`

### API (Laravel Sanctum)

- **Tokens** : Bearer tokens pour l'authentification API
- **Expiration** : Configurable dans `config/sanctum.php`
- **Stateful domains** : Configurés pour les domaines autorisés

### Mots de passe

- **Hachage** : bcrypt (par défaut Laravel)
- **Validation** : 
  - Minimum 8 caractères
  - Au moins une lettre majuscule
  - Au moins une lettre minuscule
  - Au moins un chiffre
  - Au moins un caractère spécial
- **Réinitialisation** : Support pour admin avec email de confirmation

## 🛡️ Protection contre les vulnérabilités

### SQL Injection

✅ **Protection** : Utilisation d'Eloquent ORM partout
- Toutes les requêtes utilisent des requêtes préparées
- Aucune requête SQL brute non sécurisée
- Requêtes LIKE échappées avec `addcslashes()` pour plus de sécurité

**Exemple sécurisé** :
```php
$query->where('name', 'like', '%' . addcslashes($search, '%_\\') . '%');
```

### XSS (Cross-Site Scripting)

✅ **Protection** : Blade échappe automatiquement les variables
- `{{ $variable }}` : Échappement automatique
- `{!! $variable !!}` : Utilisé uniquement pour HTML de confiance (icônes SVG, nl2br sur contenu échappé)

**Exemple sécurisé** :
```blade
{{ $product->name }}  {{-- Échappé automatiquement --}}
{!! nl2br(e($product->description)) !!}  {{-- Échappé puis HTML autorisé --}}
```

### CSRF (Cross-Site Request Forgery)

✅ **Protection** : Middleware CSRF activé par défaut
- Tous les formulaires incluent `@csrf`
- Tokens vérifiés automatiquement par Laravel

### Mass Assignment

✅ **Protection** : Tous les modèles utilisent `$fillable`
- Aucun modèle n'utilise `$guarded = []`
- Seuls les champs autorisés peuvent être assignés en masse

**Exemple** :
```php
protected $fillable = [
    'name',
    'email',
    'phone',
    // Seuls ces champs peuvent être assignés
];
```

## 🔍 Logging et Monitoring

### Logs de connexion (`login_logs`)

- **Enregistrement** : Toutes les tentatives de connexion
- **Informations** : Email, IP, localisation, user agent, statut (succès/échec)
- **Accès** : Uniquement super admin

### Logs d'actions admin (`admin_action_logs`)

- **Enregistrement** : Toutes les actions CRUD des admins
- **Informations** : 
  - Admin (nom, ID)
  - Action (create, update, delete, approve, reject)
  - Ressource (product, customer, order, category, admin)
  - IP, localisation, user agent
  - Changements détaillés (pour les modifications)
- **Accès** : Uniquement super admin
- **Service** : `AdminLogService` pour logging automatique

## 🔐 Validation des entrées

### FormRequests

Toutes les entrées utilisateur sont validées avec des FormRequests ou `$request->validate()` :

```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email',
    'password' => 'required|min:8|confirmed',
]);
```

### Règles personnalisées

- `UniquePhone` : Validation de l'unicité des numéros de téléphone
- Normalisation automatique via `PhoneHelper`

## 🌐 Headers de sécurité

### Recommandations

Ajouter dans `public/index.php` ou via middleware :

```php
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
```

## 📧 Sécurité des emails

### PHPMailer (Public)

- Configuration SMTP sécurisée
- Validation des adresses email
- Protection contre l'injection d'en-têtes

### Notifications Laravel (Admin)

- Utilisation des notifications Laravel
- Templates sécurisés
- Pas d'injection de code dans les emails

## 🔑 Gestion des clés et secrets

### Variables d'environnement

- **Fichier** : `.env` (ne jamais commiter)
- **Clés** : Générées avec `php artisan key:generate`
- **Production** : Utiliser des valeurs fortes et uniques

### Base de données

- **Utilisateur** : Compte dédié avec privilèges limités
- **Mot de passe** : Fort et unique
- **Connexion** : Via SSL/TLS en production

## 🚨 Bonnes pratiques

### Développement

1. **Ne jamais** commiter `.env` ou fichiers sensibles
2. **Toujours** valider les entrées utilisateur
3. **Utiliser** Eloquent ORM au lieu de requêtes SQL brutes
4. **Échapper** toutes les sorties avec Blade `{{ }}`
5. **Protéger** les routes sensibles avec middleware

### Production

1. **Désactiver** `APP_DEBUG=false`
2. **Utiliser** HTTPS uniquement
3. **Configurer** les headers de sécurité
4. **Limiter** les tentatives de connexion (rate limiting)
5. **Monitorer** les logs régulièrement
6. **Mettre à jour** régulièrement les dépendances

## 📊 Audit de sécurité

Un audit complet a été effectué le **2025-12-05** :

✅ **Résultat** : Aucune vulnérabilité critique identifiée
- Bonnes pratiques Laravel respectées
- Protection contre les vulnérabilités courantes
- Logging complet des actions sensibles

Voir `SECURITY_AUDIT_REPORT.md` pour plus de détails.

## 🔄 Mises à jour de sécurité

### Dépendances

```bash
composer update
npm update
```

### Laravel

Suivre les [advisories de sécurité Laravel](https://laravel.com/docs/security-advisories)

## 📞 Contact

Pour signaler une vulnérabilité de sécurité, contactez l'équipe de développement.

---

**Dernière mise à jour** : Décembre 2025


