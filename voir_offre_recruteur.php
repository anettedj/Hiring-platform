<?php
session_start();
include 'db.php';
include 'header.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

$recruteur_id = $_SESSION['user_id'];

if (isset($_GET['message']) && $_GET['message'] === 'existe'): ?>
    <div class="message-erreur">
        ❌ Cette offre existe déjà.
    </div>
<?php endif;

// Récupérer toutes les offres du recruteur
$stmt = $conn->prepare("SELECT * FROM offres_d_emploi WHERE recruteur_id = ?");
$stmt->bind_param("i", $recruteur_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<h2>Mes Offres</h2>

<?php if (isset($_GET['message']) && $_GET['message'] === 'offre_postee'): ?>
    <div class="message-succes">
        <p>✅ Offre postée avec succès !</p>
    </div>
<?php endif; ?>



<table>
    <tr>
        <th>Titre</th>
        <th>Description</th>
        <th>Secteur</th>
        <th>Actions</th>
    </tr>

    <?php
    // Afficher toutes les offres
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['titre']) . "</td>";
        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
        echo "<td>" . htmlspecialchars($row['secteur']) . "</td>";
        echo "<td><a href='voir_candidats.php?id=" . $row['id'] . "'>Voir les candidats</a></td>";
        echo "</tr>";
    }
    ?>

</table>



<?php
$stmt->close();
?>
<!-- Ajouter un lien pour revenir à la page recruteur -->
<div class="btn-retour-container">
    <a href="page_recruteur.php">Retour à l'espace recruteur</a>
</div>
<?php include 'footer.php'; ?>