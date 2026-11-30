<?php

/**
 * Fonction qui prépare et retourne la liste des derniers articles du blog.
 * Utilise l'instruction 'return' pour transmettre la collection au programme.
 */
function get_derniers_articles() {
    // Renvoyer directement le tableau associatif des articles
    return [
        [
            'id' => 1,
            'titre' => 'Comment structurer ses composants UI avec Atomic Design ?',
            'contenu' => 'Découvrez les concepts fondamentaux pour concevoir des composants modulaires.',
            'image' => 'article-example.png',
            'date_creation' => '2026-02-14',
            'categorie_libelle' => 'Développement',
            'categorie_couleur' => 'bleu'
        ],
        [
            'id' => 2,
            'titre' => 'Maîtriser les micro-interactions UX',
            'contenu' => 'Une interface belle n\'est pas suffisante : découvrez comment améliorer l\'expérience.',
            'image' => 'article-example.png',
            'date_creation' => '2026-02-10',
            'categorie_libelle' => 'Design UI/UX',
            'categorie_couleur' => 'rose'
        ]
    ];
}

// --- Bilan personnel ---
// L'encapsulation dans une fonction permet d'isoler la logique de préparation
// des données et de garder un code propre et réutilisable.
