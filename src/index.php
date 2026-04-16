<?php
/**
 * MICRO API (readonly)
 * Requirements:  PHP 8.4, Apache HTTP Server 2.4
 * @version 1.3.17
 * @author Marcel Dubizou
 * @author Katniss Everdeen
 * @license http://opensource.org/licenses/gpl-license.php GNU Public License
 */

// Configuration des headers pour l'API
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");


// Fichier JSON contenant les données de l'API
$file = 'data.json';


// Si le fichier n'existe pas, Erreur 500 !
if(!is_file($file)) {
    http_response_code(500);
    echo json_encode(['error' => 'Data Not Available'], JSON_PRETTY_PRINT); // Affichage de l'erreur au format JSON
    exit; // stop
}


$json = file_get_contents($file); // Récupération des données du fichier JSON
$data = json_decode($json, true); // Conversion du JSON en tableau PHP


// Si aucun ID n'est fourni dans l'URL
if(empty($_GET['id'])) {
    echo $json; // Affichage du JSON complet
    exit; // stop
}


// Récupération de l'id fourni dans l'URL et conversion en nombre entier
$id = intval($_GET['id']); 


// Si l'ID fourni est supérieur à 0
if($id > 0) {
    // Recherche de l'élément
    foreach($data as $item) {
        if($item['id'] == $id) { // Si l'ID correspond
            $result = json_encode($item, JSON_UNESCAPED_UNICODE|JSON_NUMERIC_CHECK|JSON_PRETTY_PRINT); // Conversion de l'élément en JSON
            echo $result; // Affichage de l'élément trouvé
            exit; // stop
        }
    }
}


// Si on arrive à ce point, aucune donnée, on déclenche une erreur 404.
http_response_code(404);
echo json_encode(["error" => "Nothing to display."], JSON_PRETTY_PRINT); // Affichage de l'erreur au format JSON
