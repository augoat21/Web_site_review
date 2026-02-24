<?php
session_start();
require 'connectBdd.php';

if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: Connexion.php');
    exit();
}

$id_utilisateur = $_SESSION['id_utilisateur'];
$id_avis = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_avis <= 0) {
    die("Avis invalide.");
}

$stmt = $cnx->prepare("
    SELECT a.id_avis, a.note, a.commentaire, s.titre
    FROM avis a
    JOIN serie s ON a.id_serie = s.id_serie
    WHERE a.id_avis = ? AND a.id_utilisateur = ?
");
$stmt->execute([$id_avis, $id_utilisateur]);
$avis = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$avis) {
    die("Avis introuvable ou vous n'êtes pas autorisé à le modifier.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = isset($_POST['note']) ? (int)$_POST['note'] : 0;
    $commentaire = isset($_POST['commentaire']) ? trim($_POST['commentaire']) : '';

    if ($note < 1 || $note > 5 || empty($commentaire)) {
        $error = "Veuillez choisir une note entre 1 et 5 et rédiger un commentaire.";
    } else {
        $stmt_update = $cnx->prepare("UPDATE avis SET note = ?, commentaire = ? WHERE id_avis = ? AND id_utilisateur = ?");
        $stmt_update->execute([$note, $commentaire, $id_avis, $id_utilisateur]);
        header('Location: mes_avis.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon avis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/1f7457abdb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style5.css">
    <script src="script1.js" defer></script>
    <style>
        .modifier-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            background: rgba(0, 0, 0, 0.75);
            border-radius: 10px;
            color: white;
        }
        .modifier-container label { display: block; margin: 15px 0 5px; font-weight: bold; }
        .modifier-container input[type="number"],
        .modifier-container textarea {
            width: 100%; padding: 10px; border-radius: 5px;
            border: 1px solid #ccc; background: #fff; color: #333; font-size: 1rem;
        }
        .modifier-container textarea { height: 150px; resize: vertical; }
        .btn-save { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        .btn-save:hover { background: #218838; }
        .btn-cancel { background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 10px; margin-left: 10px; text-decoration: none; display: inline-block; }
        .error-msg { color: #ff6b6b; margin-top: 10px; }
    </style>
</head>
<body>

<?php include 'entete.php'; ?>

<div class="modifier-container">
    <h2>Modifier mon avis</h2>
    <p><strong>Série :</strong> <?= htmlspecialchars($avis['titre']) ?></p>

    <?php if ($error) : ?>
        <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Note (1-5) :</label>
        <input type="number" name="note" min="1" max="5" value="<?= (int)$avis['note'] ?>" required>

        <label>Commentaire :</label>
        <textarea name="commentaire" required><?= htmlspecialchars($avis['commentaire']) ?></textarea>

        <button type="submit" class="btn-save">Enregistrer</button>
        <a href="mes_avis.php" class="btn-cancel">Annuler</a>
    </form>
</div>

<?php include 'piedDePage.php'; ?>

</body>
</html>
