<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "Erreur : Vous n'êtes pas connecté.";
    exit();
} else {
    echo "ID utilisateur: " . $_SESSION['user_id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $nom_poste = $_POST['nom_poste'];  // Récupération du champ 'nom_poste'
    $description = $_POST['description'];
    $secteur = $_POST['secteur'];
    $recruteur_id = $_SESSION['user_id'];

    // Vérifier si l’offre existe déjà
    $check = $conn->prepare("SELECT id FROM offres_d_emploi WHERE titre = ? AND description = ? AND secteur = ? AND recruteur_id = ?");
    $check->bind_param("sssi", $titre, $description, $secteur, $recruteur_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Offre déjà existante
        header("Location: voir_offre_recruteur.php?message=existe");
        exit();
    }

    // Insérer l'offre dans la base de données avec 'nom_poste'
    $stmt = $conn->prepare("INSERT INTO offres_d_emploi (titre, nom_poste, description, secteur, recruteur_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $titre, $nom_poste, $description, $secteur, $recruteur_id);
    $stmt->execute();
    $stmt->close();

    header("Location: voir_offre_recruteur.php?message=offre_postee");
    exit();
}
?>




