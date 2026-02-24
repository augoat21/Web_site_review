<?php
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: Connexion.php');
    exit();
}

require 'connectBdd.php';

$id_serie = isset($_GET['id_serie']) ? (int)$_GET['id_serie'] : 0;
$note = isset($_GET['note']) ? (int)$_GET['note'] : 0;

$sql = "SELECT titre FROM serie WHERE id_serie = :id_serie";
$stmt = $cnx->prepare($sql);
$stmt->execute(['id_serie' => $id_serie]);
$serie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$serie) {
    die("Série introuvable.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Donner un avis</title>
    <link rel="stylesheet" href="style8.css">
</head>
<body>

<div class="avis-form-container">
    <h2>Donner un avis</h2>
    <form action="avisdonner.php" method="POST">
        <input type="hidden" name="id_serie" value="<?= htmlspecialchars($id_serie) ?>">
        <label><strong>Série :</strong></label>
        <input type="text" value="<?= htmlspecialchars($serie['titre']) ?>" readonly>

        <label><strong>Note :</strong></label>
        <input type="number" name="note" value="<?= htmlspecialchars($note) ?>" readonly>

        <label><strong>Votre avis :</strong></label>
        <textarea name="avis" placeholder="Écrivez votre avis ici..." required></textarea>

        <button type="submit">Soumettre l'avis</button>
        <button type="button" onclick="window.history.back()">Annuler</button>
    </form>
</div>

</body>
</html>
