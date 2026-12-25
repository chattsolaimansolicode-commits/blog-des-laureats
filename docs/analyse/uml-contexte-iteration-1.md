# Diagramme de contexte — Itération 1

- **Phase :** Analyse
- **Itération du diagramme :** Itération 1 (numéro d'itération = numéro de Sprint ; une nouvelle version est créée uniquement si le diagramme évolue).
- **Sources :** [Product Backlog](../../scrum/product-backlog.md), [Personas](./personas.md).

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Laureat("Lauréat Auteur (Sara)")
actor Moderateur("Modérateur / Admin (Karim)")
Blog[Blog des Lauréats]

Visiteur -- Consulte les articles -- Blog
Laureat -- Rédige et suit ses articles -- Blog
Moderateur -- Modère les articles et catégories -- Blog
```

Le diagramme présente les acteurs externes du produit. Seule la consultation des articles est développée au Sprint 1.