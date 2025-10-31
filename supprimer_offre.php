<?php
session_start();
include 'header.php';
include 'db.php';

// Vérifier si le recruteur est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruteur') {
    header('Location: connexion.php');
    exit;
}

$recruteur_id = $_SESSION['user_id'];

// Requête préparée pour éviter les erreurs
$stmt = $conn->prepare("SELECT * FROM offres_d_emploi WHERE recruteur_id = ?");
$stmt->bind_param("i", $recruteur_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Supprimer une offre</h2>
<form action="traitement_supprimer_offre.php" method="post">
    <label for="offre">Sélectionner une offre :</label>
    <select name="offre_id" required>
        <?php while ($row = $result->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['titre']) ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Supprimer</button>
</form>

<?php if (isset($_GET['message']) && $_GET['message'] === 'offre_supprimee'): ?>
    <div class="message-succes">
        ✅ Offre supprimée avec succès.
    </div>
<?php endif; ?>

<div class="btn-retour-container">
    <a href="page_recruteur.php" class="btn-retour">Retour à l'espace recruteur</a>
</div>


<?php include 'footer.php'; ?>


