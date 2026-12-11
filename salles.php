<?php
// Exemple du cours : une API de salles. php -S localhost:8001 salles.php

// Chemin demandé, sans les "/" du début et de la fin
$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// La réponse est du JSON
header('Content-Type: application/json; charset=utf-8');

// Les données, avec la 4e salle et le champ "etage"
$salles = [
    ['id' => 1, 'nom' => 'Atelier réseau', 'places' => 16, 'etage' => 0],
    ['id' => 2, 'nom' => 'Salle de TP', 'places' => 24, 'etage' => 1],
    ['id' => 3, 'nom' => 'Amphi', 'places' => 80, 'etage' => 0],
    ['id' => 4, 'nom' => 'Salle de cours', 'places' => 30, 'etage' => 2],
];

// Envoie le code et le JSON, puis arrête le script
function repondre(int $code, array $donnees): void
{
    http_response_code($code);                          // code de statut
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE); // corps en JSON
    exit;                                               // arrêt
}

// "salles/2" devient ["salles", "2"]
$morceaux = explode('/', $chemin);

// Route inconnue
if ($morceaux[0] !== 'salles') {
    repondre(404, ['erreur' => 'Route inconnue']);
}

// /salles : la liste
if (count($morceaux) === 1) {
    repondre(200, $salles);
}

// /salles/{id} : on cherche la salle
foreach ($salles as $salle) {
    if ($salle['id'] === (int) $morceaux[1]) {
        repondre(200, $salle);
    }
}

// Rien trouvé
repondre(404, ['erreur' => 'Salle introuvable']);
