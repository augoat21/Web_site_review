<?php
require 'connectBdd.php';

$id_serie = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_serie <= 0) {
    die('Série invalide');
}

$sql = "
    SELECT
        s.id_serie, s.titre, s.description, s.date_sortie, s.image_serie,
        r.nom_realisateur,
        GROUP_CONCAT(DISTINCT a.nom_acteur ORDER BY a.nom_acteur SEPARATOR ', ') AS acteurs,
        GROUP_CONCAT(DISTINCT g.nom_genre ORDER BY g.nom_genre SEPARATOR ', ') AS genres,
        AVG(av.note) AS moyenne_note,
        COUNT(DISTINCT av.id_avis) AS nombre_avis
    FROM serie s
    JOIN realisateur r ON s.id_realisateur = r.id_realisateur
    LEFT JOIN serie_acteurs sa ON s.id_serie = sa.id_serie
    LEFT JOIN acteurs a ON sa.id_acteur = a.id_acteur
    LEFT JOIN serie_genres sg ON s.id_serie = sg.id_serie
    LEFT JOIN genre g ON sg.id_genre = g.id_genre
    LEFT JOIN avis av ON s.id_serie = av.id_serie
    WHERE s.id_serie = :id_serie
    GROUP BY s.id_serie, s.titre, s.description, s.date_sortie, s.image_serie, r.nom_realisateur
";
$stmt = $cnx->prepare($sql);
$stmt->execute([':id_serie' => $id_serie]);
$serie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$serie) {
    die('Série non trouvée');
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title><?= htmlspecialchars($serie['titre']) ?> - Détails</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/1f7457abdb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style6.css">
    <link rel="stylesheet" href="style5.css">
    <script src="script1.js" defer></script>
    <script src="script.js" defer></script>
</head>
<body>

<?php include 'entete.php'; ?>

<div class="serie-card">
    <div class="row">
        <div class="col-md-4">
            <img src="<?= htmlspecialchars($serie['image_serie']) ?>" alt="<?= htmlspecialchars($serie['titre']) ?>" class="serie-image" loading="lazy">
        </div>
        <div class="serie-content">
            <h2><?= htmlspecialchars($serie['titre']) ?></h2>
            <p><strong>Description :</strong> <?= nl2br(htmlspecialchars($serie['description'])) ?></p>
            <p><strong>Date de sortie :</strong> <?= htmlspecialchars($serie['date_sortie']) ?></p>
            <p><strong>Réalisateur :</strong> <?= htmlspecialchars($serie['nom_realisateur']) ?></p>
            <p><strong>Genres :</strong> <?= htmlspecialchars($serie['genres'] ?? '') ?></p>
            <p><strong>Acteurs :</strong> <?= htmlspecialchars($serie['acteurs'] ?? '') ?></p>
            <p><strong>Note moyenne :</strong> <?= number_format($serie['moyenne_note'] ?? 0, 1) ?> / 5 (<?= $serie['nombre_avis'] ?> avis)</p>

            <div class="avis-rating-container">
                <button class="btn-avis" onclick="toggleAvis(<?= $serie['id_serie'] ?>)">Avis (<?= $serie['nombre_avis'] ?>)</button>
                <div class="rating">
                    <input value="5" name="rate" id="star5-<?= $serie['id_serie'] ?>" type="radio">
                    <label title="Excellent" for="star5-<?= $serie['id_serie'] ?>"></label>
                    <input value="4" name="rate" id="star4-<?= $serie['id_serie'] ?>" type="radio">
                    <label title="Très bien" for="star4-<?= $serie['id_serie'] ?>"></label>
                    <input value="3" name="rate" id="star3-<?= $serie['id_serie'] ?>" type="radio">
                    <label title="Bien" for="star3-<?= $serie['id_serie'] ?>"></label>
                    <input value="2" name="rate" id="star2-<?= $serie['id_serie'] ?>" type="radio">
                    <label title="Moyen" for="star2-<?= $serie['id_serie'] ?>"></label>
                    <input value="1" name="rate" id="star1-<?= $serie['id_serie'] ?>" type="radio" checked="">
                    <label title="Pas bien" for="star1-<?= $serie['id_serie'] ?>"></label>
                </div>
            </div>

            <div class="avis-container" id="avis-<?= $serie['id_serie'] ?>" style="display: none;"></div>
        </div>
    </div>
</div>

<?php include 'piedDePage.php'; ?>

</body>
</html>
