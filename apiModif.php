<?php
// Mini API JSON : php -S localhost:8000 api.php puis http://localhost:8000

// Chemin demandé, sans les "/" du début et de la fin (ex. "capteurs/2")
$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// La page web (index.html) est servie telle quelle par le serveur PHP.
// Si le chemin est vide ou désigne un fichier existant...
if ($chemin === '' || is_file(__DIR__ . '/' . $chemin)) {
    return false; // ...on laisse le serveur PHP envoyer ce fichier
}

// Nos données : une liste de capteurs, chacun étant un tableau "clé => valeur"
$capteurs = [
    ['id' => 1, 'nom' => 'Température salle S206', 'valeur' => 21.5, 'unite' => '°C', 'actif' => true],
    ['id' => 2, 'nom' => 'Humidité salle S206', 'valeur' => 48, 'unite' => '%', 'actif' => true],
    ['id' => 3, 'nom' => 'CO2 salle S206', 'valeur' => 820, 'unite' => 'ppm', 'actif' => false],
    ['id' => 4, 'nom' => 'Luminosité salle S206', 'valeur' => 350, 'unite' => 'lx', 'actif' => true],
];

// Toutes les réponses de l'API sont du JSON (à placer avant tout affichage)
header('Content-Type: application/json; charset=utf-8');

// Envoie le code et le JSON, puis arrête le script
function repondre(int $code, array $donnees): void
{
    http_response_code($code);                               // code de statut (200, 404...)
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);      // tableau PHP -> texte JSON
    exit;                                                    // rien d'autre ne s'exécute
}

// Découpe le chemin : "capteurs/2" devient ["capteurs", "2"]
$morceaux = explode('/', $chemin);

// Route inconnue : mauvais premier mot, ou plus de 2 morceaux
if ($morceaux[0] !== 'capteurs' || count($morceaux) > 2) {
    repondre(404, ['erreur' => 'Route inconnue']);
}

// Route /capteurs : on renvoie toute la liste
if (count($morceaux) === 1) {
    repondre(200, $capteurs);
}

// Route /capteurs/{id} : on cherche le capteur, un par un
foreach ($capteurs as $capteur) {
    // (int) convertit le texte "2" en nombre 2, pour que === fonctionne
    if ($capteur['id'] === (int) $morceaux[1]) {
        repondre(200, $capteur); // trouvé
    }
}

// La boucle est finie sans rien trouver
repondre(404, ['erreur' => 'Capteur introuvable']);
//fin du code