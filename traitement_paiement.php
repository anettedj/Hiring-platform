<?php
session_start();
include 'db.php';

// Vérification des champs
if (
    isset($_POST['duree']) && !empty($_POST['duree']) &&
    isset($_POST['num_carte']) && !empty($_POST['num_carte']) &&
    isset($_POST['expiration']) && !empty($_POST['expiration']) &&
    isset($_POST['code_securite']) && !empty($_POST['code_securite'])
) {
    // Récupération des données
    $duree = $_POST['duree'];
    $num_carte = $_POST['num_carte'];
    $expiration = $_POST['expiration'];
    $code_securite = $_POST['code_securite'];

    // Calcul du montant
    $montant = 200000 * $duree;
    $_SESSION['duree'] = $duree;
    $_SESSION['montant'] = $montant;

    // Redirection vers la page de confirmation
    header('Location: confirmation_paiement.php');
    exit;
} else {
    // Si un champ est manquant, rediriger vers la page d'abonnement avec un message d'erreur
    header('Location: abonnement_recruteur.php?error=champs');
    exit;
}
?>



