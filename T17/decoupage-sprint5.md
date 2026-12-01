# Découpage du Sprint 5 en sous-tâches techniques

## Mission globale du sprint S5
Créer une page PHP modulaire qui charge une liste d'articles stockée dans un fichier de données et l'affiche proprement dans la page d'accueil via une boucle, avec une séparation claire entre les données, la logique et l'affichage.

## Tableau des 4 sous-tâches ordonnées

| Étape | Action (Intitulé technique) | Fichier cible | Condition de validation |
| :---: | :--- | :--- | :--- |
| **1** | Déclarer et structurer les données des articles | `data/articles.json` (ou `data/articles.php`) | Le fichier contient un tableau/JSON valide avec au moins 3 articles complets. |
| **2** | Écrire les fonctions de chargement et de traitement | `fonctions.php` | Les fonctions lisent les données et retournent un tableau exploitable sans erreur PHP. |
| **3** | Inclure les données et intégrer la boucle d'affichage | `index.php` / `index-template.php` | La boucle `foreach` parcourt la liste et injecte les données dans le HTML sans erreur de syntaxe. |
| **4** | Recette visuelle et vérification dans le navigateur | Navigateur Web (`localhost`) | Les articles s'affichent correctement à l'écran avec leurs titres et descriptions, sans aucun warning ni erreur PHP. |

## Confirmation de l'étape de vérification
L'étape 4 est obligatoirement dédiée à la recette finale : contrôle visuel direct dans le navigateur pour valider le rendu utilisateur et s'assurer de l'absence de bugs PHP.
