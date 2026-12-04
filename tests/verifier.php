<?php
// Étape 1 : on lit le contenu des trois fichiers de l'application.
$html = file_get_contents(__DIR__ . '/../index.html');
$css = file_get_contents(__DIR__ . '/../style.css');
$js = file_get_contents(__DIR__ . '/../script.js');

// Étape 2 : si un fichier est introuvable, le test échoue (code de sortie 1).
if ($html === false || $css === false || $js === false) {
    exit(1);
}