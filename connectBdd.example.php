<?php
// Copier ce fichier en "connectBdd.php" et remplir avec vos vraies valeurs
try {
    $cnx = new PDO(
        "mysql:host=VOTRE_HOST;dbname=VOTRE_BDD;charset=utf8mb4",
        "VOTRE_USER",
        "VOTRE_MOT_DE_PASSE",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
