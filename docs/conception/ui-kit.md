# UI Kit – Blog des Lauréats

Référence visuelle de la maquette `maquettes/index.html` (Tailwind CSS + Alpine.js).

## 1. Couleurs

| Rôle | Classe Tailwind | Usage |
|---|---|---|
| Primaire | `indigo-600` (hover `indigo-700`, fond léger `indigo-50`) | Boutons, liens actifs, logo |
| Texte principal | `slate-900` | Titres |
| Texte secondaire | `slate-600` | Paragraphes, métadonnées |
| Bordures | `slate-200` | Cartes, champs |
| Fond de page | `slate-50` | Arrière-plan |
| Fond de carte | `white` | Cartes, modale |
| Pied de page | `slate-900` + texte `slate-300` | Footer |

Couleurs par catégorie (badge : fond `-100`, texte `-700`) :

| Catégorie | Couleur |
|---|---|
| Conseils Carrière | `amber` |
| Tutoriels Laravel | `rose` |
| Insertion Professionnelle | `emerald` |
| Architecture & Bonnes Pratiques | `sky` |

## 2. Typographie

Police : `font-sans` (pile système Tailwind).

| Élément | Classes |
|---|---|
| Titre hero | `text-4xl sm:text-5xl font-bold tracking-tight` |
| Titre de section | `text-2xl font-bold` |
| Titre de carte | `text-lg font-semibold` |
| Texte courant | `text-base text-slate-600` |
| Métadonnées | `text-sm text-slate-500` |

## 3. Composants

**Bouton primaire** : `rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600`

**Bouton secondaire** : `rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100`

**Bouton filtre** : inactif `rounded-full border border-slate-300 bg-white px-4 py-1.5 text-sm text-slate-700 hover:bg-slate-100` ; actif `bg-indigo-600 border-indigo-600 text-white`

**Badge catégorie** : `rounded-full px-2.5 py-0.5 text-xs font-medium bg-{couleur}-100 text-{couleur}-700`

**Champ de recherche** : `w-full rounded-lg border border-slate-300 bg-white py-2 pl-10 pr-3 text-sm placeholder-slate-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/30`

**Carte d'article** : `flex flex-col rounded-xl border border-slate-200 bg-white p-5 text-left shadow-sm hover:border-indigo-300 hover:shadow-md` (badge, titre, extrait, auteur et durée de lecture)

**Navigation** : `sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur`. Liens `text-sm font-medium text-slate-600 hover:text-indigo-600`. Mobile (< `md`) : bouton burger et menu tiroir.

**Modale** : fond `bg-slate-900/60`, panneau `max-w-lg rounded-2xl bg-white p-6 shadow-xl`, fermeture par bouton ou touche Échap.

**État vide** : `rounded-xl border border-dashed border-slate-300 p-10 text-center text-slate-600` avec bouton « Réinitialiser les filtres ».

**Pied de page** : `bg-slate-900 text-slate-300`, 3 colonnes sur grand écran, 1 colonne sur mobile.

## 4. Grille et responsive

- Conteneur : `mx-auto max-w-6xl px-4`
- Grille d'articles : `grid gap-6 sm:grid-cols-2 lg:grid-cols-3` (1 colonne sur mobile)