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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date_sortie = $_POST['date_sortie'];
    $acteurs = explode(',', $_POST['acteurs']);
    $nom_realisateur = $_POST['nom_realisateur'];
    $genres = explode(',', $_POST['genres']);

    if (isset($_FILES['image_serie']) && $_FILES['image_serie']['error'] == 0) {
        $image_tmp_name = $_FILES['image_serie']['tmp_name'];
        $image_name = $_FILES['image_serie']['name'];
        $image_type = $_FILES['image_serie']['type'];
        $image_size = $_FILES['image_serie']['size'];

        if (strpos($image_type, 'image') !== false && $image_size <= 5 * 1024 * 1024) {
            $upload_dir = 'images/';
            $image_path = $upload_dir . basename($image_name);

            if (move_uploaded_file($image_tmp_name, $image_path)) {
                $image_serie = $image_path;

                $stmt_check_serie = $cnx->prepare("SELECT id_serie FROM serie WHERE titre = :titre");
                $stmt_check_serie->execute([':titre' => $titre]);
                $serie_existante = $stmt_check_serie->fetch(PDO::FETCH_ASSOC);

                if ($serie_existante) {
                    echo "Erreur : Une série avec le titre '$titre' existe déjà dans la base de données.";
                } else {
                    $genres_existants = true;
                    $genres_ids = [];

                    foreach ($genres as $nom_genre) {
                        $nom_genre = trim($nom_genre);
                        $stmt_check_genre = $cnx->prepare("SELECT id_genre FROM genre WHERE nom_genre = :nom_genre");
                        $stmt_check_genre->execute([':nom_genre' => $nom_genre]);
                        $genre = $stmt_check_genre->fetch(PDO::FETCH_ASSOC);

                        if (!$genre) {
                            $genres_existants = false;
                            echo "Erreur : Le genre '$nom_genre' n'existe pas dans la base de données.";
                            break;
                        } else {
                            $genres_ids[] = $genre['id_genre'];
                        }
                    }

                    if ($genres_existants) {
                        $stmt_check_real = $cnx->prepare("SELECT id_realisateur FROM realisateur WHERE nom_realisateur = :nom_realisateur");
                        $stmt_check_real->execute([':nom_realisateur' => trim($nom_realisateur)]);
                        $realisateur = $stmt_check_real->fetch(PDO::FETCH_ASSOC);

                        if (!$realisateur) {
                            $stmt_real = $cnx->prepare("INSERT INTO realisateur (nom_realisateur) VALUES (:nom_realisateur)");
                            $stmt_real->execute([':nom_realisateur' => trim($nom_realisateur)]);
                            $id_realisateur = $cnx->lastInsertId();
                        } else {
                            $id_realisateur = $realisateur['id_realisateur'];
                        }

                        $stmt = $cnx->prepare("INSERT INTO serie (titre, description, date_sortie, id_realisateur, image_serie)
                                VALUES (:titre, :description, :date_sortie, :id_realisateur, :image_serie)");
                        $stmt->execute([
                            ':titre' => $titre,
                            ':description' => $description,
                            ':date_sortie' => $date_sortie,
                            ':id_realisateur' => $id_realisateur,
                            ':image_serie' => $image_serie
                        ]);
                        $id_serie = $cnx->lastInsertId();

                        foreach ($acteurs as $nom_acteur) {
                            $nom_acteur = trim($nom_acteur);
                            $stmt_check_acteur = $cnx->prepare("SELECT id_acteur FROM acteurs WHERE nom_acteur = :nom_acteur");
                            $stmt_check_acteur->execute([':nom_acteur' => $nom_acteur]);
                            $acteur = $stmt_check_acteur->fetch(PDO::FETCH_ASSOC);

                            if (!$acteur) {
                                $stmt_acteur = $cnx->prepare("INSERT INTO acteurs (nom_acteur) VALUES (:nom_acteur)");
                                $stmt_acteur->execute([':nom_acteur' => $nom_acteur]);
                                $id_acteur = $cnx->lastInsertId();
                            } else {
                                $id_acteur = $acteur['id_acteur'];
                            }

                            $cnx->prepare("INSERT INTO serie_acteurs (id_serie, id_acteur) VALUES (:id_serie, :id_acteur)")
                                ->execute([':id_serie' => $id_serie, ':id_acteur' => $id_acteur]);
                        }

                        foreach ($genres_ids as $id_genre) {
                            $cnx->prepare("INSERT INTO serie_genres (id_serie, id_genre) VALUES (:id_serie, :id_genre)")
                                ->execute([':id_serie' => $id_serie, ':id_genre' => $id_genre]);
                        }

                        echo "Série, réalisateur, acteurs et genres ajoutés avec succès !";
                        echo '<br><a href="index.php"><button>Retour à la page d\'accueil</button></a>';
                    }
                }
            } else {
                echo "Erreur lors du téléchargement de l'image.";
                echo '<br><a href="index.php"><button>Retour à la page d\'accueil</button></a>';
            }
        } else {
            echo "Le fichier image est invalide ou trop volumineux (max 5 Mo).";
            echo '<br><a href="index.php"><button>Retour à la page d\'accueil</button></a>';
        }
    } else {
        echo "Aucune image téléchargée.";
        echo '<br><a href="index.php"><button>Retour à la page d\'accueil</button></a>';
    }
}
?>
