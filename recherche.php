<?php
require 'connectBdd.php';

header('Content-Type: application/json');

if (!isset($_GET['q'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Aucun terme de recherche fourni']);
    exit();
}

$query = '%' . $_GET['q'] . '%';

try {
    $stmt = $cnx->prepare("SELECT id_serie, titre FROM serie WHERE titre LIKE ? LIMIT 10");
    $stmt->execute([$query]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($results);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur de base de données']);
}
?>
