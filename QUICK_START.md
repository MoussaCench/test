# 🚀 Guide de démarrage rapide - Senrecolte

## Installation rapide

### 1. Prérequis
Assurez-vous d'avoir installé :
- PHP >= 8.1
- Composer
- Node.js >= 18.x
- MySQL >= 8.0

### 2. Installation automatique

```bash
# Rendre le script exécutable
chmod +x setup.sh

# Exécuter le script
./setup.sh
```

### 3. Configuration de la base de données

Créez une base de données MySQL :
```sql
CREATE DATABASE senrecolte;
```

Configurez les fichiers `.env` dans `Public/` et `Admin/` avec vos paramètres de base de données.

### 4. Migrations et données d'exemple

```bash
cd Admin
php artisan migrate
php artisan db:seed
```

### 5. Compilation des assets

**Terminal 1 - Public**
```bash
cd Public
npm run dev
```

**Terminal 2 - Admin**
```bash
cd Admin
npm run dev
```

### 6. Démarrer les serveurs

**Terminal 3 - Public**
```bash
cd Public
php artisan serve --port=8000
```

**Terminal 4 - Admin**
```bash
cd Admin
php artisan serve --port=8001
```

## Accès

- 🌐 **Interface publique** : http://localhost:8000
- 🔐 **Interface admin** : http://localhost:8001/admin/dashboard
- 📡 **API REST** : http://localhost:8000/api/products

## Connexion admin

- **Email** : `admin@senrecolte.com`
- **Mot de passe** : `password`

⚠️ **Changez ce mot de passe en production !**

## Documentation complète

Consultez les fichiers dans le dossier `docs/` :
- `INSTALLATION.md` : Guide d'installation détaillé
- `api.md` : Documentation de l'API REST
- `deployment.md` : Guide de déploiement
- `UI_GUIDE.md` : Guide UI/UX et composants
- `STRUCTURE.md` : Structure du projet

## Caractéristiques

✅ **Interface publique moderne** : Mobile-first, animations fluides, design épuré
✅ **Tableau de bord admin** : Desktop-first, gestion complète
✅ **API REST** : Prête pour intégration mobile (Flutter)
✅ **Base de données partagée** : Les deux apps utilisent la même DB
✅ **Livewire** : Composants interactifs sans JavaScript complexe
✅ **Tailwind CSS** : Design system cohérent, pas de dégradés
✅ **Animations** : Transitions fluides et micro-interactions

## Support

Pour toute question, consultez la documentation dans `docs/` ou le README principal.








