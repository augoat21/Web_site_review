<?php
// 1. Démarrer la session et vérifier la connexion
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: connexion.php');
    exit();
}

// 2. Connexion à la base de données
require 'connectBdd.php'; // Supposant que ce fichier initialise $pdo

// 3. Récupération des données du formulaire
$id_serie = isset($_POST['id_serie']) ? (int)$_POST['id_serie'] : 0;
$note = isset($_POST['note']) ? (int)$_POST['note'] : 0;
$commentaire = isset($_POST['avis']) ? trim($_POST['avis']) : ''; // 'avis' vient du name de votre textarea

// 4. Validation minimale
if ($id_serie <= 0 || $note < 1 || $note > 5 || empty($commentaire)) {
    die("Données invalides");
}

// 4.5. Vérifier si l'utilisateur a déjà posté un avis pour cette série
$stmt_check = $cnx->prepare("SELECT id_avis FROM avis WHERE id_serie = ? AND id_utilisateur = ?");
$stmt_check->execute([$id_serie, $_SESSION['id_utilisateur']]);
if ($stmt_check->fetch()) {
    die("Vous avez déjà posté un avis pour cette série.");
}

// 5. Insertion dans la base
try {
    $sql = "INSERT INTO avis (id_serie, id_utilisateur, note, commentaire, date_avis) 
            VALUES (?, ?, ?, ?, NOW())";
    
    $stmt = $cnx->prepare($sql);
    $success = $stmt->execute([
        $id_serie,
        $_SESSION['id_utilisateur'],
        $note,
        $commentaire
    ]);

    if ($success) {
        header('Location: merci.php?id_serie='.$id_serie);
        exit();
    } else {
        die("Erreur lors de l'enregistrement");
    }

} catch (PDOException $e) {
    die("Erreur base de données : " . $e->getMessage());
}
?>