# Cas d'utilisation du Sprint 1 — Itération 1

**Phase : Analyse | Sprint : 1**

## US-01 — Lire un article

```mermaid
flowchart LR
    V[Visiteur]
    subgraph B[Blog des Lauréats]
        L([UC1.1 — Consulter la liste paginée des articles publiés])
        D([UC1.2 — Lire un article publié complet])
        D -.->|«extend»| L
    end
    V --- L
    V --- D
```

## Scénario nominal

1. Le visiteur accède à la liste des articles publiés.
2. Il sélectionne un article.
3. Le système affiche le titre, l'auteur, la date et le contenu complet.

## Scénarios alternatifs

- Liste vide : afficher un message adapté.
- Article inexistant ou non publié : retourner une erreur HTTP 404.

Le périmètre est limité à US-01.