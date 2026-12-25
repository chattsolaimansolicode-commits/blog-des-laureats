# Cas d'utilisation du visiteur — Itération 1

**Phase : Analyse | Sprint : 1**

```mermaid
flowchart LR
    V[Visiteur]
    subgraph B[Blog des Lauréats]
        L([UC1.1 — Consulter la liste des articles publiés])
        D([UC1.2 — Lire un article publié complet])
        D -.->|«extend»| L
    end
    V --- L
    V --- D
```

La lecture complète est une extension facultative de la consultation de la liste.