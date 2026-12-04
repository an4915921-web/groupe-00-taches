<?php
// Étape 1 : on lit le contenu des trois fichiers de l'application.
$html = file_get_contents(__DIR__ . '/../index.html');
$css = file_get_contents(__DIR__ . '/../style.css');
$js = file_get_contents(__DIR__ . '/../script.js');

// Étape 2 : si un fichier est introuvable, le test échoue (code de sortie 1).
if ($html === false || $css === false || $js === false) {
    exit(1);
}

// Étape 3 : on vérifie que le bouton "Ajouter" existe dans la page HTML.
if (strpos($html, 'id="btn-ajouter"') === false) exit(1);

// Étape 4 : on vérifie que la fonction ajouterTache existe dans le script.
if (strpos($js, 'ajouterTache') === false) exit(1);

// Étape 5 : tout est bon, on l'affiche et on sort avec le code 0 (= réussite).
echo "OK : structure et scripts verifies.\n";
exit(0);