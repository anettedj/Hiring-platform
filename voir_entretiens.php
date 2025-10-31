<?php
session_start();
include 'header.php';
include 'db.php';

// Vérification que l'utilisateur est bien un recruteur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruteur') {
    header('Location: connexion.php');
    exit;
}

$recruteur_id = $_SESSION['user_id'];

// Requête SQL pour obtenir les entretiens du recruteur
$query = "
SELECT e.date_entretien, e.lieu_entretien, u.nom, u.prenom, o.titre
FROM entretiens e
JOIN utilisateurs u ON e.utilisateur_id = u.id
JOIN offres_d_emploi o ON e.offre_id = o.id
WHERE e.recruteur_id = $recruteur_id
ORDER BY e.date_entretien DESC
";

$result = $conn->query($query);
?>

<h2>Mes entretiens</h2>
<?php if ($result->num_rows > 0): ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Offre</th>
            <th>Date de l'entretien</th>
            <th>Lieu de l'entretien</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['nom'] ?></td>
                <td><?= $row['prenom'] ?></td>
                <td><?= $row['titre'] ?></td>
                <td><?= $row['date_entretien'] ?></td>
                <td><?= $row['lieu_entretien'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>Aucun entretien trouvé.</p>
<?php endif; ?>

<div class="btn-retour-container">
    <a href="page_recruteur.php" class="btn-retour">Retour à l'espace recruteur</a>
</div>

<?php include 'footer.php'; ?>
