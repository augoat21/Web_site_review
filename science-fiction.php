<?php
require 'connectBdd.php';

$par_page = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $par_page;

$count_stmt = $cnx->prepare("
    SELECT COUNT(DISTINCT s.id_serie)
    FROM serie s
    JOIN serie_genres sg_filter ON s.id_serie = sg_filter.id_serie
    JOIN genre g_filter ON sg_filter.id_genre = g_filter.id_genre AND g_filter.nom_genre = :genre
");
$count_stmt->execute([':genre' => 'science-fiction']);
$total_pages = max(1, ceil($count_stmt->fetchColumn() / $par_page));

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
    JOIN serie_genres sg_filter ON s.id_serie = sg_filter.id_serie
    JOIN genre g_filter ON sg_filter.id_genre = g_filter.id_genre AND g_filter.nom_genre = :genre
    LEFT JOIN serie_acteurs sa ON s.id_serie = sa.id_serie
    LEFT JOIN acteurs a ON sa.id_acteur = a.id_acteur
    LEFT JOIN serie_genres sg ON s.id_serie = sg.id_serie
    LEFT JOIN genre g ON sg.id_genre = g.id_genre
    LEFT JOIN avis av ON s.id_serie = av.id_serie
    GROUP BY s.id_serie, s.titre, s.description, s.date_sortie, s.image_serie, r.nom_realisateur
    ORDER BY s.id_serie ASC
    LIMIT :limit OFFSET :offset
";
$stmt = $cnx->prepare($sql);
$stmt->bindValue(':genre', 'science-fiction');
$stmt->bindValue(':limit', $par_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$series = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Séries - Science-fiction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/1f7457abdb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style5.css">
    <script src="script1.js" defer></script>
    <script src="script.js" defer></script>
</head>
<body>

<?php include 'entete.php'; ?>

<h1>Séries du genre Science-fiction</h1>
<div class="series-container">
    <?php if (empty($series)) : ?>
        <p>Aucune série trouvée pour ce genre.</p>
    <?php else : ?>
        <?php foreach ($series as $serie) : ?>
            <div class="serie-card">
                <img class="serie-image" loading="lazy" src="<?= htmlspecialchars($serie['image_serie']) ?>" alt="Image de <?= htmlspecialchars($serie['titre']) ?>">
                <div class="serie-content">
                    <h2><?= htmlspecialchars($serie['titre']) ?></h2>
                    <p class="description"><?= nl2br(htmlspecialchars($serie['description'])) ?></p>

                    <div class="serie-details" style="display: none;">
                        <p><strong>Date de sortie :</strong> <?= htmlspecialchars($serie['date_sortie']) ?></p>
                        <p><strong>Réalisateur :</strong> <?= htmlspecialchars($serie['nom_realisateur']) ?></p>
                        <p><strong>Acteurs :</strong> <?= htmlspecialchars($serie['acteurs'] ?? '') ?></p>
                        <p><strong>Genres :</strong> <?= htmlspecialchars($serie['genres'] ?? '') ?></p>
                        <p><strong>Note moyenne :</strong> <?= number_format($serie['moyenne_note'] ?? 0, 1) ?>/5 (<?= $serie['nombre_avis'] ?> avis)</p>

                        <div class="avis-rating-container">
                            <button class="btn-avis" onclick="toggleAvis(<?= $serie['id_serie'] ?>)">Avis (<?= $serie['nombre_avis'] ?>)</button>
                            <div class="rating">
                                <input value="5" name="rate-<?= $serie['id_serie'] ?>" id="star5-<?= $serie['id_serie'] ?>" type="radio">
                                <label title="Excellent" for="star5-<?= $serie['id_serie'] ?>"></label>
                                <input value="4" name="rate-<?= $serie['id_serie'] ?>" id="star4-<?= $serie['id_serie'] ?>" type="radio">
                                <label title="Très bien" for="star4-<?= $serie['id_serie'] ?>"></label>
                                <input value="3" name="rate-<?= $serie['id_serie'] ?>" id="star3-<?= $serie['id_serie'] ?>" type="radio">
                                <label title="Bien" for="star3-<?= $serie['id_serie'] ?>"></label>
                                <input value="2" name="rate-<?= $serie['id_serie'] ?>" id="star2-<?= $serie['id_serie'] ?>" type="radio">
                                <label title="Moyen" for="star2-<?= $serie['id_serie'] ?>"></label>
                                <input value="1" name="rate-<?= $serie['id_serie'] ?>" id="star1-<?= $serie['id_serie'] ?>" type="radio" checked="">
                                <label title="Pas bien" for="star1-<?= $serie['id_serie'] ?>"></label>
                            </div>
                        </div>
                    </div>

                    <div class="avis-container" id="avis-<?= $serie['id_serie'] ?>" style="display: none;"></div>

                    <button class="btn-details" onclick="toggleDetails(this)">En savoir plus</button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="pagination">
    <?php if ($page > 1) : ?>
        <a href="?page=<?= $page - 1 ?>">‹ Précédent</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
        <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($page < $total_pages) : ?>
        <a href="?page=<?= $page + 1 ?>">Suivant ›</a>
    <?php endif; ?>
</div>

<?php include 'piedDePage.php'; ?>

</body>
</html>
