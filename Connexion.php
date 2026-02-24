<?php
session_start(); // Démarrer la session

// Inclure le fichier de connexion à la base de données
require 'connectBdd.php';

// Initialiser la variable pour les messages d'erreur
$error_message = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    try {
        // Requête SQL pour vérifier l'utilisateur
        $sql = "SELECT * FROM utilisateur WHERE email = :email";
        $stmt = $cnx->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérifier si l'utilisateur existe
        if ($utilisateur) {
            // Vérifier le mot de passe
            if (password_verify($pass, $utilisateur['mot_de_passe'])) {
                // Stocker les informations de l'utilisateur dans la session
                $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
                $_SESSION['nom_utilisateur'] = $utilisateur['nom_utilisateur'];

                // Rediriger vers index.php
                header("location: index.php");
                exit();
            } else {
                $error_message = "Mot de passe incorrect";
            }
        } else {
            $error_message = "Email incorrect ou introuvable";
        }
    } catch (PDOException $e) {
        $error_message = "ERREUR PDO : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login form</title>
  <link rel="stylesheet" href="style1.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
  <div class="container">
    <div class="form-box box">
      <header>Connexion</header>
      <hr>
      <form action="#" method="POST">
        <div class="form-box">
          <div class="input-container">
            <input class="input-field" type="email" placeholder="Email" name="email" required>
          </div>
          <div>
            <a href="index.php" class="arrow">&#8592; Retour</a>
          </div>
          <div class="input-container">
            <div class="password-container">
             <input class="input-field password" type="password" placeholder="Mot de passe" name="password" required>
             <i class="fa fa-eye icon toggle"></i> 
            </div>
          </div>
          <input type="submit" name="login" id="submit" value="Connexion" class="btn">
          <div class="links1">
            Vous n'avez pas de compte ? <a href="Inscription.php">S'inscrire !</a>
          </div>
        </div>
        <?php if (!empty($error_message)): ?>
  <p class="error-message"><?php echo $error_message; ?></p>
<?php endif; ?>
    </form>
    </div>
  </div>
  <script>
    const toggle = document.querySelector(".toggle"),
      input = document.querySelector(".password");
    toggle.addEventListener("click", () => {
      if (input.type === "password") {
        input.type = "text";
        toggle.classList.replace("fa-eye-slash", "fa-eye");
      } else {
        input.type = "password";
      }
    })
  </script>
</body>
</html>