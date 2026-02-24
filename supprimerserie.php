<?php
session_start();
require 'connectBdd.php';

if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: Connexion.php');
    exit();
}
$stmt_role = $cnx->prepare("SELECT role FROM utilisateur WHERE id_utilisateur = ?");
$stmt_role->execute([$_SESSION['id_utilisateur']]);
$role = $stmt_role->fetchColumn();
if ($role !== 'admin') {
    header('Location: index.php');
    exit();
}

$stmt = $cnx->query("SELECT id_serie, titre FROM serie ORDER BY titre ASC");
$series = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style7.css">
    <title>Supprimer une série</title>
</head>
<body>

<h2>🗑️ Supprimer une série</h2>

<form action="supprimerserietrait.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette série ?')">
    <label for="id_serie">Choisissez une série :</label>
    <select name="id_serie" id="id_serie" required>
        <option value="">Sélectionnez une série </option>
        <?php foreach ($series as $serie) : ?>
            <option class="box" value="<?= htmlspecialchars($serie['id_serie']) ?>"><?= htmlspecialchars($serie['titre']) ?> </option>
        <?php endforeach; ?>
    </select>
    <br><br>
    <button type="submit">🗑️ Supprimer</button>
    <a href="index.php"><button type="button" class="btn-retour">🏠 Retour à l'accueil</button></a>
</form>

</body>
</html>
