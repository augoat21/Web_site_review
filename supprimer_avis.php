<?php
session_start();
require 'connectBdd.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: connexion.php');
    exit();
}

// Vérifier si l'ID de l'avis est présent dans l'URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: mes_avis.php');
    exit();
}

$id_avis = $_GET['id'];
$id_utilisateur = $_SESSION['id_utilisateur'];

// Vérifier que l'avis appartient bien à l'utilisateur avant de le supprimer
$sql_verif = "SELECT id_avis FROM avis WHERE id_avis = :id_avis AND id_utilisateur = :id_utilisateur";
$stmt_verif = $cnx->prepare($sql_verif);
$stmt_verif->execute([
    ':id_avis' => $id_avis,
    ':id_utilisateur' => $id_utilisateur
]);

if ($stmt_verif->rowCount() === 0) {
    // L'avis n'existe pas ou n'appartient pas à l'utilisateur
    $_SESSION['erreur'] = "Cet avis n'existe pas ou vous n'avez pas la permission de le supprimer.";
    header('Location: mes_avis.php');
    exit();
}

// Supprimer l'avis
try {
    $sql_suppression = "DELETE FROM avis WHERE id_avis = :id_avis";
    $stmt_suppression = $cnx->prepare($sql_suppression);
    $stmt_suppression->execute([':id_avis' => $id_avis]);
    
    $_SESSION['success'] = "Votre avis a été supprimé avec succès.";
    header('Location: mes_avis.php');
    exit();
    
} catch (PDOException $e) {
    die("Erreur lors de la suppression de l'avis : " . $e->getMessage());
}
?>
