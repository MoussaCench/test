# Guide UI/UX - Senrecolte

Guide des composants, couleurs et animations utilisés dans le projet.

## Palette de couleurs

### Couleurs principales
- **Primary (Vert)** : `#22c55e` - Actions principales, liens, accents
- **Secondary (Jaune)** : `#eab308` - Actions secondaires, highlights
- **Accent (Orange)** : `#f97316` - Alertes, notifications importantes

### Couleurs neutres
- **Neutral 50-900** : Échelle de gris pour textes, backgrounds, bordures

### Utilisation
- **Pas de dégradés** : Utilisez uniquement des couleurs unies
- **Contraste** : Respectez les ratios WCAG pour l'accessibilité

## Typographie

### Polices
- **Sans-serif** : Inter (corps de texte)
- **Display** : Poppins (titres, headers)

### Tailles
- Titres : `text-3xl`, `text-4xl`, `text-6xl`
- Sous-titres : `text-xl`, `text-2xl`
- Corps : `text-base` (16px par défaut)
- Petits textes : `text-sm`, `text-xs`

## Composants

### Boutons

```html
<!-- Bouton primaire -->
<button class="btn btn-primary">Action</button>

<!-- Bouton secondaire -->
<button class="btn btn-secondary">Action</button>

<!-- Bouton outline -->
<button class="btn btn-outline">Action</button>
```

### Cards

```html
<div class="card">
  <!-- Contenu -->
</div>
```

### Inputs

```html
<input type="text" class="input" placeholder="Texte...">
```

## Animations

### Fade In
```html
<div class="animate-fade-in">
  <!-- Contenu -->
</div>
```

### Slide Up
```html
<div class="animate-slide-up">
  <!-- Contenu -->
</div>
```

### Délais d'animation
```html
<div class="animate-fade-in" style="animation-delay: 0.1s">
  <!-- Contenu -->
</div>
```

### Hover effects
- **Cards** : `hover:shadow-medium hover:-translate-y-1`
- **Boutons** : `active:scale-[0.98]`
- **Images** : `hover:scale-110 transition-transform duration-500`

## Responsive

### Breakpoints Tailwind
- `sm` : 640px
- `md` : 768px
- `lg` : 1024px
- `xl` : 1280px

### Stratégie
- **Public** : Mobile-first
- **Admin** : Desktop-first, responsive tablette

## Micro-interactions

1. **Hover sur boutons** : Légère élévation, changement de couleur
2. **Clic sur boutons** : Scale à 0.98
3. **Hover sur cards** : Élévation de 4px, ombre plus prononcée
4. **Hover sur images** : Zoom à 110%
5. **Transitions** : Durée de 200-300ms pour fluidité

## Accessibilité

- **Focus states** : Ring visible sur tous les éléments interactifs
- **Contrastes** : Respect des ratios WCAG AA minimum
- **Labels** : Tous les inputs ont des labels associés
- **ARIA** : Utilisé pour les éléments interactifs complexes

## Exemples de composants

### Product Card
```html
<div class="card animate-fade-in">
  <div class="relative h-48 bg-neutral-100">
    <img src="..." class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-500">
  </div>
  <div class="p-4">
    <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
    <p class="text-2xl font-bold text-primary-600">{{ $price }} FCFA</p>
  </div>
</div>
```

### Stat Card (Admin)
```html
<div class="card p-6">
  <div class="flex items-center justify-between">
    <div>
      <p class="text-sm text-neutral-600">Total</p>
      <p class="text-3xl font-bold">{{ $count }}</p>
    </div>
    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
      <!-- Icône -->
    </div>
  </div>
</div>
```








