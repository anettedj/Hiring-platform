<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entretien_id = $_POST['entretien_id'];
    $action = $_POST['action'];

    if (in_array($action, ['confirmé', 'annulé'])) {
        $stmt = $conn->prepare("UPDATE entretiens SET statut = ? WHERE id = ?");
        $stmt->bind_param("si", $action, $entretien_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: mes_entretiens.php");
    exit();
}
?>
