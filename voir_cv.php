<?php
session_start();
include 'header.php';
include 'db.php';

// Vérification que l'utilisateur est bien un recruteur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruteur') {
    header('Location: connexion.php');
    exit;
}

if (isset($_GET['utilisateur_id'])) {
    $utilisateur_id = filter_var($_GET['utilisateur_id'], FILTER_VALIDATE_INT);

    if ($utilisateur_id === false || $utilisateur_id <= 0) {
        echo "<p style='color: red;'>Identifiant du candidat invalide.</p>";
    } else {
        // Récupérer les informations du candidat (CV)
        $query = $conn->prepare("SELECT nom, prenom, cv FROM utilisateurs WHERE id = ?");
        $query->bind_param("i", $utilisateur_id);
        $query->execute();
        $result = $query->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            echo "<h2>CV de " . htmlspecialchars($row['nom']) . " " . htmlspecialchars($row['prenom']) . "</h2>";

            // Vérifier si le CV existe
            $cv = $row['cv'];
            $cv_path = 'uploads/' . $cv;
            if ($cv && file_exists($cv_path)) {
                // Afficher le CV sous forme de lien
                echo "<a href='" . htmlspecialchars($cv_path) . "' target='_blank'>Voir le CV</a>";
            } else {
                echo "<p style='color: red;'>Pas de CV disponible ou fichier introuvable.</p>";
            }
        } else {
            echo "<p style='color: red;'>Candidat introuvable.</p>";
        }
        $query->close();
    }
} else {
    echo "<p style='color: red;'>Identifiant du candidat manquant.</p>";
}
?>

<div class="btn-retour-container">
    <a href="voir_candidats.php" class="btn-retour">Retour à la liste des candidats</a>
</div>

<?php include 'footer.php'; ?>
