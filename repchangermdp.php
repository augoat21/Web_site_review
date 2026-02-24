<?php
session_start();
require 'connectBdd.php'; // Connexion à la base de données

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: connexion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_utilisateur = $_SESSION['id_utilisateur'];
    $ancien_mdp_1 = $_POST['ancien_mdp_1'];
    $ancien_mdp_2 = $_POST['ancien_mdp_2'];
    $nouveau_mdp = $_POST['nouveau_mdp'];

    // Vérifier que les anciens mots de passe saisis sont identiques
    if ($ancien_mdp_1 !== $ancien_mdp_2) {
        die("Les anciens mots de passe ne correspondent pas.");
    }

    // Récupérer le mot de passe actuel haché depuis la base de données
    $sql = "SELECT mot_de_passe FROM utilisateur WHERE id_utilisateur = :id_utilisateur";
    $stmt = $cnx->prepare($sql);
    $stmt->bindParam(':id_utilisateur', $id_utilisateur);
    $stmt->execute();
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur || !password_verify($ancien_mdp_1, $utilisateur['mot_de_passe'])) {
        die("L'ancien mot de passe est incorrect.");
    }

    // Vérifier que le nouveau mot de passe est différent de l'ancien
    if (password_verify($nouveau_mdp, $utilisateur['mot_de_passe'])) {
        die("Le nouveau mot de passe doit être différent de l'ancien.");
    }

    // Hacher le nouveau mot de passe
    $nouveau_mdp_hache = password_hash($nouveau_mdp, PASSWORD_DEFAULT);

    // Mettre à jour le mot de passe dans la base de données
    $sql_update = "UPDATE utilisateur SET mot_de_passe = :nouveau_mdp WHERE id_utilisateur = :id_utilisateur";
    $stmt_update = $cnx->prepare($sql_update);
    $stmt_update->bindParam(':nouveau_mdp', $nouveau_mdp_hache);
    $stmt_update->bindParam(':id_utilisateur', $id_utilisateur);
    $stmt_update->execute();

    echo "Mot de passe changé avec succès !";
}
?>
