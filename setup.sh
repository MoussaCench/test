#!/bin/bash

# Script d'installation pour Senrecolte
# Ce script configure les deux projets Laravel (Public et Admin)

set -e

echo "🚀 Installation de Senrecolte..."
echo ""

# Couleurs
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Vérification des prérequis
echo "📋 Vérification des prérequis..."
command -v php >/dev/null 2>&1 || { echo "❌ PHP n'est pas installé"; exit 1; }
command -v composer >/dev/null 2>&1 || { echo "❌ Composer n'est pas installé"; exit 1; }
command -v npm >/dev/null 2>&1 || { echo "❌ npm n'est pas installé"; exit 1; }
echo -e "${GREEN}✅ Prérequis OK${NC}"
echo ""

# Installation du projet Public
echo -e "${BLUE}📦 Installation du projet Public...${NC}"
if [ ! -d "Public" ]; then
    echo "Création du projet Public..."
    composer create-project laravel/laravel Public
fi

cd Public
if [ ! -f ".env" ]; then
    cp .env.example .env
    php artisan key:generate
fi

if ! composer show livewire/livewire >/dev/null 2>&1; then
    composer require livewire/livewire
fi

if [ ! -d "node_modules" ]; then
    npm install
    npm install -D tailwindcss postcss autoprefixer
    if [ ! -f "tailwind.config.js" ]; then
        npx tailwindcss init -p
    fi
fi

cd ..

# Installation du projet Admin
echo -e "${BLUE}📦 Installation du projet Admin...${NC}"
if [ ! -d "Admin" ]; then
    echo "Création du projet Admin..."
    composer create-project laravel/laravel Admin
fi

cd Admin
if [ ! -f ".env" ]; then
    cp .env.example .env
    php artisan key:generate
fi

if ! composer show livewire/livewire >/dev/null 2>&1; then
    composer require livewire/livewire
fi

if [ ! -d "node_modules" ]; then
    npm install
    npm install -D tailwindcss postcss autoprefixer
    if [ ! -f "tailwind.config.js" ]; then
        npx tailwindcss init -p
    fi
fi

cd ..

echo ""
echo -e "${GREEN}✅ Installation terminée !${NC}"
echo ""
echo "📝 Prochaines étapes :"
echo "1. Configurez vos fichiers .env dans Public/ et Admin/ avec vos paramètres de base de données"
echo "2. Exécutez les migrations depuis Admin : cd Admin && php artisan migrate && php artisan db:seed"
echo "3. Compilez les assets :"
echo "   - cd Public && npm run dev"
echo "   - cd Admin && npm run dev"
echo "4. Lancez les serveurs :"
echo "   - cd Public && php artisan serve --port=8000"
echo "   - cd Admin && php artisan serve --port=8001"








