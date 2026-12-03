<?php

// PHP-CS-FIXER : vérifie (et corrige sur demande) la mise en forme du code,
// pour que tout le projet ait le même style, quel que soit l'auteur.
//   composer cs      vérifie seulement (c'est ce que lance `composer qa`)
//   composer cs:fix  corrige les fichiers

// Les fichiers contrôlés : les mêmes dossiers que PHPStan.
$finder = (new PhpCsFixer\Finder())
    ->in([
        __DIR__.'/bin',
        __DIR__.'/config',
        __DIR__.'/public',
        __DIR__.'/src',
        __DIR__.'/tests',
    ])
    // Fichiers réécrits automatiquement par Symfony : les reformater
    // créerait des différences à chaque mise à jour.
    ->notPath([
        'bundles.php',
        'reference.php',
    ])
;

return (new PhpCsFixer\Config())
    // Autorise les règles « risky » (qui peuvent changer le comportement du
    // code), mais seulement celles listées ci-dessous.
    ->setRiskyAllowed(true)
    ->setRules([
        // PER Coding Style : le standard de style de la communauté PHP.
        '@PER-CS' => true,
        // Ajoute declare(strict_types=1) en tête de chaque fichier : PHP
        // refuse alors les conversions de types implicites (ex. passer "12"
        // à un paramètre int). Seule règle risky activée.
        'declare_strict_types' => true,
    ])
    ->setFinder($finder)
;
