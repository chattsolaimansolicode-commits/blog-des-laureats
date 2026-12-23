# Comprendre le User Flow — Real Estate Portal

**Projet :** Real Estate Portal  
**Branche :** `sprint0`

## 1. Scénario principal

Un visiteur ouvre la plateforme, consulte les biens immobiliers, recherche un bien et affiche ses détails.

## 2. Diagramme Mermaid

```mermaid
flowchart TD
    A([Début]) --> B[Ouvrir le site]
    B --> C[Page d'accueil]
    C --> D[Consulter les biens]
    D --> E[Rechercher un bien]
    E --> F{Résultat trouvé ?}
    F -->|Oui| G[Afficher les résultats]
    G --> H[Sélectionner un bien]
    H --> I[Consulter les détails]
    I --> J([Fin])
    F -->|Non| K[Afficher aucun résultat]
    K --> L[Modifier la recherche]
    L --> E
```

## 3. Explication

- **Début :** Le visiteur ouvre le site.
- **Recherche :** Il cherche un bien immobilier.
- **Décision :** Le système vérifie si des résultats existent.
- **Oui :** Le visiteur consulte les détails du bien.
- **Non :** Il modifie sa recherche.

## 4. Conclusion

Le User Flow permet de visualiser les étapes de navigation et les choix de l'utilisateur pour rendre le Real Estate Portal simple et facile à utiliser.

**Livrable :** `tutoriels/design/parcours-utilisateur-prototypage/user-flow/decouvrir-user-flow.md`