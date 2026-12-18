# User Flow — Blog des Lauréats

## 1. Objectif

Représenter le parcours des utilisateurs sur la page d'accueil du Blog des Lauréats afin de faciliter l'accès aux articles, aux profils des lauréats et à l'espace de connexion.

## 2. Acteurs

| Acteur | Besoin |
|---|---|
| Youssef — Apprenant | Rechercher et consulter des articles utiles. |
| Sara — Lauréate | Accéder à son espace personnel via la connexion. |
| Visiteur / Recruteur | Découvrir les articles et les profils des lauréats. |

## 3. Diagramme User Flow

```mermaid
flowchart TD
    A[Accueil] --> B[Découvrir le blog]
    B --> C{Choix de l'utilisateur}

    C -->|Espace Lauréat| D[Page de connexion]
    D --> E[Se connecter]

    C -->|Explorer les articles| F[Rechercher ou filtrer]
    F --> G{Articles trouvés ?}

    G -->|Non| H[Afficher aucun résultat]
    H --> I[Réinitialiser les filtres]
    I --> F

    G -->|Oui| J[Afficher les articles]
    J --> K{Action souhaitée}

    K -->|Lire| L[Consulter l'article]
    K -->|Voir auteur| M[Consulter le profil du lauréat]
```

## 4. Description des étapes

1. **Accueil :** l'utilisateur découvre la plateforme.
2. **Navigation :** il choisit entre l'espace Lauréat et l'exploration des articles.
3. **Connexion :** la lauréate accède à la page `/login`.
4. **Recherche :** l'apprenant ou le visiteur recherche un article ou choisit une catégorie.
5. **Résultats :** le système affiche les articles correspondants.
6. **Consultation :** l'utilisateur lit un article ou consulte le profil de son auteur.

## 5. Cas particuliers

- Aucun résultat : afficher un message et proposer de réinitialiser les filtres.
- Version mobile : afficher un menu compact et une carte par ligne.
- Erreur de chargement : afficher un message avec un bouton pour réessayer.

## 6. Résultat attendu

Le parcours permet aux utilisateurs de naviguer facilement sur la plateforme, de consulter les expériences des lauréats et d'accéder à leur espace personnel.