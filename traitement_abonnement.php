<?php
session_start();
include 'header.php';
include 'db.php';

// Vérification de l'identité du recruteur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruteur') {
    header('Location: connexion.php');
    exit;
}

// Récupérer les données du formulaire d'abonnement
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $date_debut = date('Y-m-d');  // Date du début de l'abonnement
    $fin_abonnement = date('Y-m-d', strtotime('+1 month'));  // Date de fin d'abonnement (par exemple 1 mois après le début)

    // Préparer la requête pour mettre à jour la date d'abonnement et la date de fin d'abonnement
    $query = "UPDATE recruteurs SET date_abonnement = ?, fin_abonnement = ? WHERE id = ?";
    
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("ssi", $date_debut, $fin_abonnement, $user_id);
        if ($stmt->execute()) {
            // Rediriger vers la page recruteur après un abonnement réussi
            header('Location: page_recruteur.php');
            exit;
        } else {
            // Gestion des erreurs si l'exécution échoue
            echo "<p style='color:red;'>Erreur lors de l'abonnement. Veuillez réessayer.</p>";
        }
    } else {
        echo "<p style='color:red;'>Erreur lors de la préparation de la requête.</p>";
    }
}
?>
