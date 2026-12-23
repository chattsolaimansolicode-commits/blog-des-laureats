# UI Kit — Real Estate Portal

**Projet :** Real Estate Portal  
**Branche :** `sprint0`  
**Technologies :** Tailwind CSS et Preline UI

## 1. Palette de couleurs et typographie

### Couleurs

| Élément | Classe Tailwind |
|---|---|
| Couleur principale | `bg-blue-600` |
| Couleur secondaire | `bg-slate-800` |
| Fond de page | `bg-gray-50` |
| Fond des cartes | `bg-white` |
| Texte principal | `text-gray-900` |
| Texte secondaire | `text-gray-500` |

### Tailles de texte

| Élément | Classe Tailwind |
|---|---|
| Grand titre | `text-3xl font-bold` |
| Titre de section | `text-2xl font-semibold` |
| Titre de carte | `text-lg font-semibold` |
| Texte normal | `text-sm` |

### Bordures et ombres
- Coins arrondis : `rounded-lg`
- Ombre légère : `shadow-sm`
- Espacement : `p-4` et `gap-4`

## 2. Les 4 composants principaux

### 1. Header (Navigation)
- **Rôle :** Afficher le logo et les liens de navigation.
- **Mobile :** Menu compact avec `flex justify-between`.
- **Desktop :** Navigation horizontale avec `md:flex`.

### 2. Hero Section
- **Rôle :** Présenter la plateforme et faciliter la recherche immobilière.
- **Mobile :** `flex-col text-center`.
- **Desktop :** `md:flex-row md:items-center`.

### 3. Property Card
- **Rôle :** Présenter un bien avec son image, son titre, son prix et son adresse.
- **Mobile :** `grid grid-cols-1`.
- **Desktop :** `md:grid-cols-3`.
- **Style :** `rounded-lg shadow-sm p-4`.

### 4. Footer
- **Rôle :** Afficher les informations et les liens utiles.
- **Mobile :** `flex-col text-center`.
- **Desktop :** `md:flex-row md:justify-between`.

## 3. Conclusion

Cet UI Kit permet de garder une identité visuelle cohérente et une interface responsive sur toutes les pages du Real Estate Portal.

**Livrable :** `tutoriels/design/parcours-utilisateur-prototypage/prototypage-ui-kit/decouvrir-ui-kit.md`