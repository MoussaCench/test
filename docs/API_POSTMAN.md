# Collection Postman - API Senrecolte

## Import de la collection

1. Ouvrez Postman
2. Cliquez sur "Import"
3. Importez le fichier `Senrecolte_API.postman_collection.json` (à créer)

## Variables d'environnement

Créez un environnement Postman avec :
- `base_url` : `http://localhost:8002`
- `api_token` : (sera rempli après login)

## Endpoints principaux

### Auth
- `POST /api/v1/auth/register` - Inscription
- `POST /api/v1/auth/login` - Connexion
- `POST /api/v1/auth/logout` - Déconnexion (nécessite token)
- `GET /api/v1/auth/user` - Utilisateur actuel (nécessite token)

### Produits
- `GET /api/v1/products` - Liste des produits
- `GET /api/v1/products/{id}` - Détail produit

### Catégories
- `GET /api/v1/categories` - Liste des catégories
- `GET /api/v1/categories/{id}` - Détail catégorie

### Commandes
- `POST /api/v1/orders` - Créer une commande (nécessite token)
- `GET /api/v1/orders/{id}` - Détail commande (nécessite token)

## Authentification

Pour les endpoints protégés, ajoutez dans les headers :
```
Authorization: Bearer {token}
```








