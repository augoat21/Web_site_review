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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_serie'])) {
    $id_serie = intval($_POST['id_serie']);

    try {
        $stmt = $cnx->prepare("SELECT id_realisateur FROM serie WHERE id_serie = ?");
        $stmt->execute([$id_serie]);
        $serie = $stmt->fetch(PDO::FETCH_ASSOC);
        $id_realisateur = $serie['id_realisateur'];

        $stmt = $cnx->prepare("SELECT id_acteur FROM serie_acteurs WHERE id_serie = ?");
        $stmt->execute([$id_serie]);
        $acteurs = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $cnx->prepare("DELETE FROM serie_acteurs WHERE id_serie = ?")->execute([$id_serie]);
        $cnx->prepare("DELETE FROM serie_genres WHERE id_serie = ?")->execute([$id_serie]);
        $cnx->prepare("DELETE FROM avis WHERE id_serie = ?")->execute([$id_serie]);

        $cnx->prepare("DELETE FROM serie WHERE id_serie = ?")->execute([$id_serie]);

        foreach ($acteurs as $id_acteur) {
            $stmt = $cnx->prepare("SELECT COUNT(*) FROM serie_acteurs WHERE id_acteur = ?");
            $stmt->execute([$id_acteur]);
            if ($stmt->fetchColumn() == 0) {
                $cnx->prepare("DELETE FROM acteurs WHERE id_acteur = ?")->execute([$id_acteur]);
            }
        }

        $stmt = $cnx->prepare("SELECT COUNT(*) FROM serie WHERE id_realisateur = ?");
        $stmt->execute([$id_realisateur]);
        if ($stmt->fetchColumn() == 0) {
            $cnx->prepare("DELETE FROM realisateur WHERE id_realisateur = ?")->execute([$id_realisateur]);
        }

        echo "Série et ses dépendances supprimées avec succès.";
        echo '<br><a href="supprimerserie.php"><button>Retour</button></a>';
    } catch (PDOException $e) {
        echo "Erreur lors de la suppression : " . $e->getMessage();
        echo '<br><a href="supprimerserie.php"><button>Retour</button></a>';
    }
} else {
    echo "Aucune série sélectionnée.";
    echo '<br><a href="supprimerserie.php"><button>Retour</button></a>';
}
?>
