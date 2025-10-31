<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['offre_id'])) {
    $offre_id = $_POST['offre_id'];

    $stmt = $conn->prepare("DELETE FROM offres_d_emploi WHERE id = ? AND recruteur_id = ?");
    $stmt->bind_param("ii", $offre_id, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();

    header("Location: supprimer_offre.php?message=offre_supprimee");
    exit();
}

?>
