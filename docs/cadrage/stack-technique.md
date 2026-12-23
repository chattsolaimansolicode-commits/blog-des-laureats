# Stack Technique & Outils — Blog des Lauréats

**Projet :** Blog des Lauréats, plateforme Web et application Android de consultation d'articles.  
**Méthodologie :** Agile/Scrum et TDD (Test-Driven Development).

## 1. Exigences techniques

Le projet doit répondre aux exigences suivantes :

- Charger rapidement les articles et les profils de lauréats.
- Séparer clairement interface, logique métier et accès aux données.
- Protéger contre les injections SQL, les attaques XSS et les requêtes CSRF.
- Garantir une authentification sécurisée des auteurs et administrateurs.
- Fournir une interface responsive sur ordinateur, tablette et smartphone.
- Limiter l'application Android native à la consultation et à la lecture.

## 2. Backend

### Laravel

Laravel en PHP est retenu pour son architecture MVC et sa séparation des responsabilités.

- Eloquent ORM facilite la gestion des lauréats, articles, catégories et utilisateurs.
- Blade propose des composants réutilisables pour les interfaces Web.
- Les middleware centralisent les autorisations des auteurs et administrateurs.
- La validation et les protections intégrées renforcent la sécurité.
- Laravel peut être réutilisé dans la solution mobile NativePHP.

### MySQL

MySQL assure la gestion des données structurées du projet.

- Les clés étrangères préservent l'intégrité des relations.
- Les transactions ACID sécurisent les modifications.
- Son intégration avec Laravel et Eloquent est mature.
- Il convient aux environnements Windows locaux et de production.

## 3. Frontend

- **Tailwind CSS** : interfaces rapides, cohérentes et responsive grâce aux utilitaires et breakpoints.
- **Preline UI** : composants prêts à l'emploi intégrés avec Tailwind et Blade.
- **Alpine.js** : gestion légère des menus, filtres, modales et notifications.
- **Vite** : optimisation des ressources CSS et JavaScript en production.

## 4. Développement mobile

NativePHP est retenu pour Android afin de réutiliser Laravel et une partie du code existant.

Cela simplifie le développement et la maintenance sans maintenir deux applications distinctes.

| Critère | NativePHP | API + Flutter/React Native |
|---|---|---|
| Codebase | Réutilisation importante | Environnements applicatifs séparés |
| Développement | Approche simplifiée | Développement supplémentaire |
| Maintenance | Logique centralisée | Deux applications à maintenir |
| Adéquation | Adapté au périmètre limité | Approche plus complète, mais complexe |

## 5. Qualité et assistance IA

Les tests automatisés sont retenus afin de respecter la méthodologie TDD et de prévenir les régressions :

- PHPUnit ou Pest permettent de mettre en œuvre le cycle Red-Green-Refactor dans l'écosystème Laravel.
- Les tests unitaires et fonctionnels vérifient la création, l'affichage, le filtrage des articles et les règles d'accès.
- Les tests sont exécutés avant les phases d'intégration et de déploiement.
- Ils permettent de vérifier le fonctionnement des fonctionnalités après chaque modification.

## 6. Applications Mobiles (NativePHP ou Kotlin pour Android)

Une application mobile pourra compléter le site web si le projet en a besoin.
**NativePHP** et **Kotlin pour Android** sont deux options, selon la cible et
le niveau d'intégration mobile souhaité.

- **NativePHP** permet de créer une application mobile avec l'écosystème PHP
  et Laravel. La réutilisation des compétences et d'une partie de la logique
  Laravel peut accélérer le développement.
- **Kotlin** est le choix natif pour une application Android. Il donne un
  accès direct aux outils et fonctions de la plateforme Android, avec une
  expérience adaptée à cet environnement.
- Ces options sont des voies de développement distinctes. Le choix dépendra
  des besoins mobiles ; elles ne sont pas nécessaires au site web actuel.

## 7. Qualité & Tests Automatisés (TDD)

Le projet applique une démarche **TDD (Test-Driven Development)** afin de
sécuriser chaque incrément de sprint.

### GitHub Copilot

GitHub Copilot est retenu comme outil d'assistance au développement :

- Il s'intègre à l'environnement de développement.
- Il facilite la rédaction de code PHP et Laravel.
- Il peut assister dans la création des migrations, factories, validations et tests.
- Il réduit la rédaction répétitive de code.
- Les propositions générées doivent être vérifiées, testées et validées par le développeur.

### Antigravity

Antigravity est retenu comme outil d'assistance pour les tâches de développement impliquant plusieurs fichiers :

- Il facilite la réalisation de tâches impliquant les modèles, contrôleurs, vues, routes et tests.
- Il aide à produire et structurer la documentation technique.
- Il permet d'assister dans les tâches répétitives liées au terminal.
- Il facilite la vérification de la cohérence entre les spécifications et les différentes parties du projet.

