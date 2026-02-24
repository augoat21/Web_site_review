<?php
session_start(); // Démarrer la session

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: connexion.php"); // Rediriger vers la page de connexion
    exit();
}

// Inclure le fichier de connexion à la base de données
require 'connectBdd.php';

// Récupérer les informations de l'utilisateur
$id_utilisateur = $_SESSION['id_utilisateur'];
$sql_utilisateur = "SELECT nom_utilisateur, email, mot_de_passe FROM utilisateur WHERE id_utilisateur = :id_utilisateur";
$stmt_utilisateur = $cnx->prepare($sql_utilisateur);
$stmt_utilisateur->bindParam(':id_utilisateur', $id_utilisateur);
$stmt_utilisateur->execute();
$utilisateur = $stmt_utilisateur->fetch(PDO::FETCH_ASSOC);

// Récupérer le nombre d'avis postés par l'utilisateur
$sql_avis = "SELECT COUNT(*) AS nombre_avis FROM avis WHERE id_utilisateur = :id_utilisateur";
$stmt_avis = $cnx->prepare($sql_avis);
$stmt_avis->bindParam(':id_utilisateur', $id_utilisateur);
$stmt_avis->execute();
$nombre_avis = $stmt_avis->fetch(PDO::FETCH_ASSOC)['nombre_avis'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche Utilisateur</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="fiche-utilisateur">
        <h1>Fiche Utilisateur</h1>
        <div class="info">
            <label>Nom d'utilisateur :</label>
            <span><?php echo htmlspecialchars($utilisateur['nom_utilisateur']); ?></span>
        </div>
        <div class="info">
            <label>Email :</label>
            <span><?php echo htmlspecialchars($utilisateur['email']); ?></span>
        </div>
        <div class="info">
            <label>Mot de passe :</label>
            <div class="mot-de-passe">
                <span id="mot-de-passe">••••••••</span>
                <button onclick="afficherMotDePasse()">Affichage haché</button>
            </div>
        </div>
        <div class="info">
            <label>Nombre d'avis postés :</label>
            <span><?php echo htmlspecialchars($nombre_avis); ?></span>
        </div>
        <a href="index.php">Retour à l'accueil</a>
        <a href="changermdp.php">Changer de mot de passe</a>
    </div>

    <script>
        function afficherMotDePasse() {
            const motDePasse = document.getElementById('mot-de-passe');
            if (motDePasse.textContent === '••••••••') {
                motDePasse.textContent = '<?php echo htmlspecialchars($utilisateur['mot_de_passe']); ?>';
            } else {
                motDePasse.textContent = '••••••••';
            }
        }
    </script>
</body>
</html>