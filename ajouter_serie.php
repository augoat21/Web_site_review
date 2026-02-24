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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Série</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/1f7457abdb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style4.css">
    <script src="script1.js" defer></script>
</head>
<body>
<?php include 'entete.php'; ?>

    <h2>Ajouter une Série</h2>
    <form action="ajout_serietrait.php" method="POST" enctype="multipart/form-data">
    <label>Titre :</label>
    <input type="text" name="titre" required><br>

    <label>Description :</label>
    <textarea name="description" required></textarea><br>

    <label>Date de sortie :</label>
    <input type="date" name="date_sortie" required><br>

    <label>Nom Réalisateur :</label>
    <input type="text" name="nom_realisateur" required><br>

    <label>Acteurs (séparés par une virgule) :</label>
    <input type="text" name="acteurs" required><br>

    <label>Genre(s) (séparés par une virgule) :</label>
    <input type="text" name="genres" required><br>

    <label>Image de la Série :</label>
    <input type="file" name="image_serie" accept="image/*" required><br>

    <button type="submit">Ajouter</button>
</form>

    <a href="index.php" class="btn-retour1">← Retour à l'accueil</a>
</body>
</html>
