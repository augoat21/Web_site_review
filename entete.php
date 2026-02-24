<?php
if (!isset($cnx)) {
    require 'connectBdd.php';
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['id_utilisateur'])) {
    $id_utilisateur = $_SESSION['id_utilisateur'];
    $stmt = $cnx->prepare("SELECT nom_utilisateur, role FROM utilisateur WHERE id_utilisateur = ?");
    $stmt->execute([$id_utilisateur]);
    $utilisateur = $stmt->fetch();

    if ($utilisateur) {
        $nom_utilisateur = $utilisateur['nom_utilisateur'];
        $role_utilisateur = $utilisateur['role'];
    } else {
        $nom_utilisateur = "Utilisateur";
        $role_utilisateur = "utilisateur";
    }
} else {
    $nom_utilisateur = null;
    $role_utilisateur = "utilisateur";
}
?>

<?php if ($role_utilisateur === 'admin') : ?>
  <nav class="navbar navbar-expand-lg navbar-dark bg-black">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <img src="images/AVIWO.png" alt="Aviwo" height="60">
      </a>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="ajouter_serie.php">Ajouter une série</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="supprimerserie.php">Supprimer une série</a>
        </li>
      </ul>
      <form class="d-flex search-form">
        <div class="input-group">
          <input id="searchInput" class="form-control search-input" type="search" placeholder="Cherchez votre série" aria-label="Rechercher">
          <button class="btn search-btn" type="submit">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </form>
      <div id="searchResults" class="search-results"></div>
      <div class="dropdown1">
        <a class="btn btn-outline-light dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fas fa-user"></i> <?php echo htmlspecialchars($nom_utilisateur); ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuLink">
          <li><a class="dropdown-item" href="monprofil.php"><i class="fas fa-user-circle"></i> Mon Profil</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
        </ul>
      </div>
    </div>
  </nav>
<?php else : ?>
  <nav class="navbar navbar-expand-lg navbar-dark bg-black">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <img src="images/AVIWO.png" alt="Aviwo" height="60">
      </a>
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">Genre</a>
          <div class="dropdown-menu">
            <div class="dropdown-list-container">
              <ul>
                <li><a class="dropdown-item" href="action.php">Action</a></li>
                <li><a class="dropdown-item" href="aventure.php">Aventure</a></li>
                <li><a class="dropdown-item" href="comedie.php">Comédie</a></li>
                <li><a class="dropdown-item" href="drame.php">Drame</a></li>
                <li><a class="dropdown-item" href="fantastique.php">Fantastique</a></li>
              </ul>
              <ul>
                <li><a class="dropdown-item" href="horreur.php">Horreur</a></li>
                <li><a class="dropdown-item" href="romance.php">Romance</a></li>
                <li><a class="dropdown-item" href="science-fiction.php">Science-fiction</a></li>
                <li><a class="dropdown-item" href="judiciaire.php">Judiciaire</a></li>
                <li><a class="dropdown-item" href="thriller.php">Thriller</a></li>
              </ul>
            </div>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">Classement</a>
          <div class="dropdown-menu">
            <ul class="list-unstyled">
              <li><a class="dropdown-item" href="mieuxnotés.php">Les mieux notés</a></li>
              <li><a class="dropdown-item" href="plusvues.php">Les plus notés</a></li>
            </ul>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">Calendrier</a>
          <div class="dropdown-menu">
            <ul class="list-unstyled">
              <li><a class="dropdown-item" href="cetteannee.php">Cette année</a></li>
              <li><a class="dropdown-item" href="avenir.php">À venir</a></li>
            </ul>
          </div>
        </li>
      </ul>
      <form class="d-flex search-form">
        <div class="input-group">
          <input id="searchInput" class="form-control search-input" type="search" placeholder="Cherchez votre série" aria-label="Rechercher">
          <button class="btn search-btn" type="submit">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </form>
      <div id="searchResults" class="search-results"></div>
      <div class="dropdown1">
        <?php if (isset($nom_utilisateur)) : ?>
          <a class="btn btn-outline-light dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-user"></i> <?php echo htmlspecialchars($nom_utilisateur); ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuLink">
            <li><a class="dropdown-item" href="monprofil.php"><i class="fas fa-user-circle"></i> Profil</a></li>
            <li><a class="dropdown-item" href="mes_avis.php"><i class="fas fa-comment"></i> Mes avis</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
          </ul>
        <?php else : ?>
          <a href="Connexion.php" class="button">Connexion</a>
          <a href="Inscription.php" class="button-inscription">Inscription</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
<?php endif; ?>
