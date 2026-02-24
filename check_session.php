<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['id_utilisateur'])) {
    echo json_encode(['isLoggedIn' => true]);
} else {
    echo json_encode(['isLoggedIn' => false]);
}
?>