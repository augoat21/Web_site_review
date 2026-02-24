<?php

session_start();
include "connectBdd.php";

$error_message = "";
$success_message = "";

if (isset($_POST['register'])) {
    $name = htmlspecialchars($_POST['nom_utilisateur']);
    $email = htmlspecialchars($_POST['email']);
    $pass = $_POST['mot_de_passe'];
    $cpass = $_POST['cpass'];

    // Vérifier si l'email existe déjà
    $check = "SELECT * FROM utilisateur WHERE email = :email";
    $stmt = $cnx->prepare($check);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $error_message = "⚠️ Cet e-mail est déjà utilisé !";
    } else {
        if ($pass === $cpass) {
            $passwd = password_hash($pass, PASSWORD_DEFAULT);

            $sql = "INSERT INTO utilisateur(nom_utilisateur, email, mot_de_passe) VALUES(:name, :email, :passwd)";
            $stmt = $cnx->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':passwd', $passwd);
            $result = $stmt->execute();

            if ($result) {
                $success_message = "✅ Inscription réussie ! <a href='connexion.php'>Se connecter</a>";
            } else {
                $error_message = "❌ Une erreur s'est produite, veuillez réessayer.";
            }
        } else {
            $error_message = "⚠️ Les mots de passe ne correspondent pas.";
        }
    }
}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription</title>
  <link rel="stylesheet" href="style1.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
  <div class="container">
    <div class="form-box box">
      <header>Inscription</header>
      <hr>

      <!-- Affichage des messages -->
      <?php if (!empty($error_message)) : ?>
        <p class="error-message"><?php echo $error_message; ?></p>
      <?php endif; ?>

      <?php if (!empty($success_message)) : ?>
        <p class="success-message"><?php echo $success_message; ?></p>
      <?php endif; ?>

      <form action="" method="POST">
        <div class="form-box">
          <div>
            <a href="index.php" class="arrow">&#8592; Retour</a>
          </div>
          <div class="input-container">
            <input class="input-field" type="text" placeholder="Nom d'utilisateur" name="nom_utilisateur" required>
          </div>
          <div class="input-container">
            <input class="input-field" type="email" placeholder="Email" name="email" required>
          </div>
          <div class="input-container">
            <div class="password-container">
              <input class="input-field password" type="password" placeholder="Mot de passe" name="mot_de_passe" required>
              <i class="fa fa-eye icon toggle"></i>
            </div>
          </div>
          <div class="input-container">
            <div class="password-container">
              <input class="input-field password" type="password" placeholder="Confirmer le mot de passe" name="cpass" required>
              <i class="fa fa-eye icon toggle"></i>
            </div>
          </div>
        </div>
        <center><input type="submit" name="register" id="submit" value="Inscription" class="btn"></center>
        <div class="links">
          Vous avez déjà un compte ? <a href="connexion.php">Se connecter !</a>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.querySelectorAll(".toggle").forEach(toggle => {
      toggle.addEventListener("click", () => {
        const input = toggle.previousElementSibling;
        if (input.type === "password") {
          input.type = "text";
          toggle.classList.replace("fa-eye", "fa-eye-slash");
        } else {
          input.type = "password";
          toggle.classList.replace("fa-eye-slash", "fa-eye");
        }
      });
    });
  </script>
</body>
</html>

