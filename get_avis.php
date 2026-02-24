<?php
require 'connectBdd.php';

header('Content-Type: application/json');

if (!isset($_GET['id_serie']) || !is_numeric($_GET['id_serie'])) {
    echo json_encode(['error' => 'ID série invalide']);
    exit();
}

$id_serie = (int)$_GET['id_serie'];

$sql = "
    SELECT
        a.note,
        a.commentaire,
        DATE_FORMAT(a.date_avis, '%d/%m/%Y à %H:%i') AS date_formatee,
        COALESCE(u.nom_utilisateur, 'Anonyme') AS nom_utilisateur
    FROM avis a
    LEFT JOIN utilisateur u ON a.id_utilisateur = u.id_utilisateur
    WHERE a.id_serie = :id_serie
    ORDER BY a.date_avis DESC
";

try {
    $stmt = $cnx->prepare($sql);
    $stmt->execute([':id_serie' => $id_serie]);
    $avis = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($avis as &$a) {
        $a['commentaire'] = nl2br(htmlspecialchars($a['commentaire']));
        $a['nom_utilisateur'] = htmlspecialchars($a['nom_utilisateur']);
    }
    echo json_encode($avis);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Erreur de base de données']);
}
?>
