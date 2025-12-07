# Guide d'installation - Senrecolte

Guide détaillé pour installer et configurer les deux applications Laravel.

## Prérequis

- PHP >= 8.1 avec extensions : mbstring, xml, curl, zip, pdo, pdo_mysql
- Composer
- Node.js >= 18.x et npm
- MySQL >= 8.0

## Installation étape par étape

### 1. Cloner ou télécharger le projet

```bash
cd /chemin/vers/votre/projet
# Si vous avez le projet dans un repo Git
git clone https://github.com/votre-repo/senrecolte.git
cd senrecolte
```

### 2. Exécuter le script d'installation (optionnel)

```bash
chmod +x setup.sh
./setup.sh
```

Ou suivez les étapes manuelles ci-dessous.

### 3. Installation manuelle

#### Projet Public

```bash
cd Public

# Installer les dépendances PHP
composer install

# Copier et configurer .env
cp .env.example .env
php artisan key:generate

# Installer Livewire
composer require livewire/livewire

# Installer les dépendances Node
npm install
npm install -D tailwindcss postcss autoprefixer

# Initialiser Tailwind
npx tailwindcss init -p
```

#### Projet Admin

```bash
cd ../Admin

# Installer les dépendances PHP
composer install

# Copier et configurer .env
cp .env.example .env
php artisan key:generate

# Installer Livewire
composer require livewire/livewire

# Installer les dépendances Node
npm install
npm install -D tailwindcss postcss autoprefixer

# Initialiser Tailwind
npx tailwindcss init -p
```

### 4. Configuration de la base de données

#### Créer la base de données MySQL

```sql
CREATE DATABASE senrecolte CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'senrecolte_user'@'localhost' IDENTIFIED BY 'votre_mot_de_passe';
GRANT ALL PRIVILEGES ON senrecolte.* TO 'senrecolte_user'@'localhost';
FLUSH PRIVILEGES;
```

#### Configurer les fichiers .env

**Public/.env**
```env
APP_NAME="Senrecolte Public"
APP_ENV=local
APP_KEY=base64:... (généré par key:generate)
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=senrecolte
DB_USERNAME=senrecolte_user
DB_PASSWORD=votre_mot_de_passe
```

**Admin/.env**
```env
APP_NAME="Senrecolte Admin"
APP_ENV=local
APP_KEY=base64:... (généré par key:generate)
APP_DEBUG=true
APP_URL=http://localhost:8001

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=senrecolte
DB_USERNAME=senrecolte_user
DB_PASSWORD=votre_mot_de_passe
```

### 5. Migrations et Seeders

⚠️ **IMPORTANT** : Exécutez les migrations uniquement depuis le projet **Admin** :

```bash
cd Admin
php artisan migrate
php artisan db:seed
```

Cela créera :
- Les tables de la base de données
- Un compte administrateur (admin@senrecolte.com / password)
- 3 catégories (Mil, Maïs, Arachides)
- 3 producteurs
- 8 produits d'exemple

### 6. Compilation des assets

#### Public
```bash
cd Public
npm run dev
# ou pour la production
npm run build
```

#### Admin
```bash
cd Admin
npm run dev
# ou pour la production
npm run build
```

### 7. Démarrer les serveurs

#### Terminal 1 - Public
```bash
cd Public
php artisan serve --port=8000
```

#### Terminal 2 - Admin
```bash
cd Admin
php artisan serve --port=8001
```

### 8. Accéder aux applications

- **Interface publique** : http://localhost:8000
- **Interface admin** : http://localhost:8001/admin/dashboard
- **API REST** : http://localhost:8000/api/products

### 9. Connexion admin

- Email : `admin@senrecolte.com`
- Mot de passe : `password`

⚠️ **Changez ce mot de passe en production !**

**Réinitialisation mot de passe** :
- Cliquez sur "Mot de passe oublié ?" sur la page de connexion
- Entrez votre email
- Vous recevrez un email avec un lien de réinitialisation

## Dépannage

### Erreur "Class not found"
```bash
composer dump-autoload
```

### Erreur de permissions (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Erreur "Vite manifest not found"
```bash
npm run build
```

### Erreur de base de données
- Vérifiez que MySQL est démarré
- Vérifiez les identifiants dans .env
- Vérifiez que la base de données existe

## Prochaines étapes

1. Configurez votre environnement de production
2. Changez les mots de passe par défaut
3. Configurez les emails (SMTP)
4. Configurez le stockage des images (S3, local, etc.)
5. Configurez les notifications WhatsApp

## Support

Consultez la documentation dans le dossier `docs/` pour plus d'informations.







