
# ADR-01 — Architecture MVC + Couche Service

## 1. Contexte

Dans le Sprint 1, la User Story US-01 permet au lecteur
de consulter un article publié.

Placer les requêtes et la logique métier dans le
contrôleur risque de le rendre trop complexe.

## 2. Décision

Nous choisissons l'architecture MVC + Couche Service
pour séparer les responsabilités.

```mermaid
flowchart LR
    U[Utilisateur] --> C[Contrôleur]
    C --> S[Service]
    S --> M[Modèle]
    M --> DB[(Base de données)]
    C --> V[Vue]
```

### Responsabilités

- Contrôleur : reçoit la requête, appelle le Service
  et retourne la Vue.
- Service : gère la logique métier des articles.
- Modèle : gère l'accès aux données.
- Vue : affiche les informations au lecteur.

## 3. Conséquences

### Avantages

- Séparation des responsabilités.
- Contrôleurs simples.
- Code facile à maintenir.
- Logique métier facile à tester.

### Inconvénients

- Un fichier Service supplémentaire.
- Une organisation plus complexe pour les cas simples.




