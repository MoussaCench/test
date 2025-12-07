# API REST - Senrecolte

Documentation de l'API REST exposée depuis le projet **Public** sous `/api/*`.

## Base URL

```
http://localhost:8000/api
```

## Authentification

L'API utilise Laravel Sanctum pour l'authentification par tokens. Pour les endpoints protégés, incluez le token dans l'en-tête :

```
Authorization: Bearer {token}
```

## Endpoints

### Produits

#### Liste des produits
```
GET /api/products
```

**Paramètres de requête :**
- `category_id` (optionnel) : Filtrer par catégorie
- `search` (optionnel) : Recherche par nom ou description
- `per_page` (optionnel, défaut: 15) : Nombre d'éléments par page

**Exemple de réponse :**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Mil Rouge Premium",
      "slug": "mil-rouge-premium",
      "description": "Mil rouge de qualité supérieure",
      "price": "1500.00",
      "unit": "kg",
      "stock": 500,
      "category": {
        "id": 1,
        "name": "Mil"
      },
      "producer": {
        "id": 1,
        "name": "Ferme A"
      }
    }
  ],
  "current_page": 1,
  "per_page": 15,
  "total": 8
}
```

#### Détail d'un produit
```
GET /api/products/{slug}
```

**Exemple de réponse :**
```json
{
  "id": 1,
  "name": "Mil Rouge Premium",
  "slug": "mil-rouge-premium",
  "description": "Mil rouge de qualité supérieure",
  "price": "1500.00",
  "unit": "kg",
  "stock": 500,
  "images": ["url1", "url2"],
  "category": {
    "id": 1,
    "name": "Mil"
  },
  "producer": {
    "id": 1,
    "name": "Ferme A",
    "is_verified": true
  }
}
```

### Catégories

#### Liste des catégories
```
GET /api/categories
```

**Exemple de réponse :**
```json
[
  {
    "id": 1,
    "name": "Mil",
    "slug": "mil",
    "description": "Céréale nutritive riche en protéines",
    "is_active": true
  }
]
```

#### Détail d'une catégorie
```
GET /api/categories/{id}
```

**Exemple de réponse :**
```json
{
  "id": 1,
  "name": "Mil",
  "slug": "mil",
  "description": "Céréale nutritive riche en protéines",
  "products": [
    {
      "id": 1,
      "name": "Mil Rouge Premium",
      "price": "1500.00"
    }
  ]
}
```

## Codes de statut HTTP

- `200` : Succès
- `404` : Ressource non trouvée
- `401` : Non authentifié
- `422` : Erreur de validation

## Exemples d'utilisation

### JavaScript (Fetch)
```javascript
fetch('http://localhost:8000/api/products')
  .then(response => response.json())
  .then(data => console.log(data));
```

### cURL
```bash
curl -X GET http://localhost:8000/api/products
```

### Flutter (Dart)
```dart
final response = await http.get(
  Uri.parse('http://localhost:8000/api/products'),
  headers: {
    'Accept': 'application/json',
  },
);
```








