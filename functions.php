<?php
// Afficher un message d'erreur
function afficherErreur($message) {
    echo "<div class='erreur'>$message</div>";
}

// Vérifier si l'utilisateur est connecté
function estConnecte() {
    return isset($_SESSION['user_id']);
}

// Rediriger vers une autre page
function rediriger($url) {
    header("Location: $url");
    exit;
}
?>
