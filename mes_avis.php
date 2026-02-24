<?php
session_start();
require 'connectBdd.php'; // Fichier qui initialise $pdo et la session

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: connexion.php');
    exit();
}

$id_utilisateur = $_SESSION['id_utilisateur'];

// Récupérer les avis de l'utilisateur avec les détails des séries
$sql = "
    SELECT 
        a.id_avis,
        a.note,
        a.commentaire,
        DATE_FORMAT(a.date_avis, '%d/%m/%Y à %H:%i') AS date_formatee,
        s.titre,
        s.image_serie,
        s.id_serie
    FROM avis a
    JOIN serie s ON a.id_serie = s.id_serie
    WHERE a.id_utilisateur = :id_utilisateur
    ORDER BY a.date_avis DESC
";

try {
    $stmt = $cnx->prepare($sql);
    $stmt->execute([':id_utilisateur' => $id_utilisateur]);
    $avis = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des avis : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Avis</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .mes-avis-container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }
        .avis-card {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            padding: 15px;
            background:rgb(109, 163, 218);
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .serie-poster {
            width: 120px;
            height: 180px;
            object-fit: cover;
            border-radius: 4px;
        }
        .avis-content {
            flex: 1;
        }
        .avis-note {
            color: #FFC107;
            font-weight: bold;
            font-size: 1.2em;
            margin: 5px 0;
        }
        .avis-comment {
            margin: 10px 0;
            line-height: 1.5;
        }
        .avis-date {
            color: #6c757d;
            font-size: 0.9em;
        }
        .no-reviews {
            text-align: center;
            padding: 50px 0;
            color: #6c757d;
        }
        .btn-modifier, .btn-supprimer {
            padding: 5px 10px;
            margin-right: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-modifier {
            background-color: #4CAF50;
            color: white;
        }
        .btn-supprimer {
            background-color: #f44336;
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'entete.php'; ?>

    <main class="mes-avis-container">
        <h1>Mes Avis</h1>
        
        <?php if (empty($avis)) : ?>
            <div class="no-reviews">
                <p>Vous n'avez pas encore posté d'avis.</p>
                <a href="index.php" class="btn">Découvrir des séries</a>
            </div>
        <?php else : ?>
            <?php foreach ($avis as $a) : ?>
                <div class="avis-card">
                    <?php if (!empty($a['image_serie'])) : ?>
                        <img src="<?= htmlspecialchars($a['image_serie']) ?>"
                             alt="Affiche de <?= htmlspecialchars($a['titre']) ?>"
                             class="serie-poster" loading="lazy">
                    <?php endif; ?>
                    
                    <div class="avis-content">
                        <h2><?= htmlspecialchars($a['titre']) ?></h2>
                        <div class="avis-note">Note : <?= $a['note'] ?>/5</div>
                        <div class="avis-date">Posté le <?= $a['date_formatee'] ?></div>
                        <p class="avis-comment"><?= nl2br(htmlspecialchars($a['commentaire'])) ?></p>
                        
                        <div class="avis-actions">
                            <a href="modifier_avis.php?id=<?= $a['id_avis'] ?>" class="btn-modifier">Modifier</a>
                            <a href="supprimer_avis.php?id=<?= $a['id_avis'] ?>" class="btn-supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet avis ?')">Supprimer</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <?php include 'piedDePage.php'; ?>
</body>
</html>