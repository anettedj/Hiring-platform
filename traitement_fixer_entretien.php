<?php
session_start();
include 'db.php';

// Vérification que l'utilisateur est bien un recruteur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruteur') {
    header('Location: connexion.php');
    exit;
}

if (isset($_POST['utilisateur_id'], $_POST['date_entretien'], $_POST['lieu_entretien'])) {
    $utilisateur_id = $_POST['utilisateur_id'];
    $date_entretien = $_POST['date_entretien'];
    $lieu_entretien = $_POST['lieu_entretien'];

    // Récupérer l'ID de l'offre associée à cette candidature
    $query_offre = "
    SELECT offre_id 
    FROM candidatures 
    WHERE utilisateur_id = $utilisateur_id
    LIMIT 1
    ";

    $result_offre = $conn->query($query_offre);
    if ($result_offre) {
        $row_offre = $result_offre->fetch_assoc();
        $offre_id = $row_offre['offre_id'];

        // Insertion dans la table des entretiens
        $query = "
        INSERT INTO entretiens (utilisateur_id, recruteur_id, offre_id, date_entretien, lieu_entretien)
        VALUES ($utilisateur_id, {$_SESSION['user_id']}, $offre_id, '$date_entretien', '$lieu_entretien')
        ";

        if ($conn->query($query)) {
            echo "<p>Entretien fixé avec succès!</p>";
            header('Location: page_recruteur.php');  // Redirection vers l'espace recruteur
            exit;
        } else {
            // Si la requête échoue, affiche l'erreur
            echo "<p>Erreur lors de l'ajout de l'entretien: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>Erreur lors de la récupération de l'offre associée à ce candidat.</p>";
    }
}
?>

