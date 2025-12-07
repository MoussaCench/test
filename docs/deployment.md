# Guide de déploiement - Senrecolte

Ce guide explique comment déployer les deux applications Laravel (Public et Admin) en production.

## Prérequis serveur

- PHP >= 8.1 avec extensions : mbstring, xml, curl, zip, pdo, pdo_mysql
- Composer
- Node.js >= 18.x et npm
- MySQL >= 8.0
- Nginx ou Apache
- SSL Certificate (Let's Encrypt recommandé)

## Configuration Nginx

### Public (port 80/443)
```nginx
server {
    listen 80;
    server_name senrecolte.com www.senrecolte.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name senrecolte.com www.senrecolte.com;
    root /var/www/senrecolte/Public/public;
    
    ssl_certificate /etc/letsencrypt/live/senrecolte.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/senrecolte.com/privkey.pem;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    
    index index.php;
    charset utf-8;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }
    
    error_page 404 /index.php;
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Admin (port 8080/8443)
```nginx
server {
    listen 8080;
    server_name admin.senrecolte.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 8443 ssl http2;
    server_name admin.senrecolte.com;
    root /var/www/senrecolte/Admin/public;
    
    ssl_certificate /etc/letsencrypt/live/admin.senrecolte.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/admin.senrecolte.com/privkey.pem;
    
    # ... même configuration que Public
}
```

## Étapes de déploiement

### 1. Cloner le projet
```bash
cd /var/www
git clone https://github.com/votre-repo/senrecolte.git
cd senrecolte
```

### 2. Installer les dépendances

#### Public
```bash
cd Public
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

#### Admin
```bash
cd ../Admin
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

### 3. Configuration .env

Configurez les fichiers `.env` pour chaque projet avec les paramètres de production :

**Public/.env et Admin/.env**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://senrecolte.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=senrecolte
DB_USERNAME=votre_user
DB_PASSWORD=votre_password
```

### 4. Générer les clés
```bash
cd Public && php artisan key:generate
cd ../Admin && php artisan key:generate
```

### 5. Migrations et Seeders
```bash
cd Admin
php artisan migrate --force
php artisan db:seed --force
```

### 6. Permissions
```bash
cd /var/www/senrecolte
sudo chown -R www-data:www-data Public/storage Public/bootstrap/cache
sudo chown -R www-data:www-data Admin/storage Admin/bootstrap/cache
sudo chmod -R 775 Public/storage Public/bootstrap/cache
sudo chmod -R 775 Admin/storage Admin/bootstrap/cache
```

### 7. Optimisations Laravel
```bash
cd Public
php artisan config:cache
php artisan route:cache
php artisan view:cache

cd ../Admin
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## CRON Jobs

Ajoutez cette ligne au crontab pour la queue Laravel :
```bash
* * * * * cd /var/www/senrecolte/Public && php artisan schedule:run >> /dev/null 2>&1
```

## Monitoring

- Surveillez les logs : `/var/www/senrecolte/Public/storage/logs`
- Configurez un monitoring (ex: Laravel Telescope en production avec authentification)

## Sécurité

- Changez le mot de passe admin par défaut
- Activez le firewall (UFW)
- Configurez les backups automatiques de la base de données
- Utilisez HTTPS uniquement
- Limitez les tentatives de connexion

## Backup

Script de backup automatique :
```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u user -p senrecolte > /backups/senrecolte_$DATE.sql
```








