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
    $utilisateur_id = $_GET['utilisateur_id'];

    // Récupérer les informations du candidat pour fixer un entretien
    $query = "
        SELECT u.nom, u.prenom, o.titre
        FROM candidatures c
        JOIN utilisateurs u ON c.utilisateur_id = u.id
        JOIN offres_d_emploi o ON c.offre_id = o.id
        WHERE u.id = $utilisateur_id
    ";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();

    if ($row) {
        echo "<h2>Fixer un entretien pour " . $row['nom'] . " " . $row['prenom'] . "</h2>";
        echo "<p>Offre : " . $row['titre'] . "</p>";

        // Formulaire pour fixer l'entretien
        echo "
            <form action='traitement_fixer_entretien.php' method='POST'>
                <input type='hidden' name='utilisateur_id' value='$utilisateur_id'>
                <label for='date_entretien'>Date de l'entretien :</label>
                <input type='date' name='date_entretien' required>

                <label for='lieu_entretien'>Lieu de l'entretien :</label>
                <input type='text' name='lieu_entretien' required><br>

                <button type='submit'>Fixer l'entretien</button>
            </form>
        ";
    } else {
        echo "<p>Candidat introuvable.</p>";
    }
} else {
    echo "<p>Identifiant du candidat manquant.</p>";
}

?>

<div class="btn-retour-container">
    <a href="voir_candidats.php" class="btn-retour">Retour à la liste des candidats</a>
</div>

<?php include 'footer.php'; ?>
