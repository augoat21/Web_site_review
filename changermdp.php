<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Changer le mot de passe</title>
    <link rel="stylesheet" href="style3.css"> <!-- Lien vers le fichier CSS -->
</head>
<body>
    <div class="container">
        <h1>Changer votre mot de passe</h1>
        <form action="repchangermdp.php" method="post">
            <div class="input-group">
                <label>Ancien mot de passe :</label>
                <input type="password" name="ancien_mdp_1" required>
            </div>

            <div class="input-group">
                <label>Confirmez l'ancien mot de passe :</label>
                <input type="password" name="ancien_mdp_2" required>
            </div>

            <div class="input-group">
                <label>Nouveau mot de passe :</label>
                <input type="password" name="nouveau_mdp" required>
            </div>

            <button type="submit"> Mettre à jour</button>
        </form>
        <a href="monprofil.php" class="back-link">Retour au profil</a>
    </div>
</body>
</html>
