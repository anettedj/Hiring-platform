<?php
session_start();
include 'header.php';
include 'db.php';

$utilisateur_id = $_SESSION['user_id'];

$query = "
SELECT o.titre, c.date_candidature, o.secteur
FROM candidatures c
JOIN offres_d_emploi o ON c.offre_id = o.id
WHERE c.utilisateur_id = ?
ORDER BY c.date_candidature DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $utilisateur_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Mes candidatures</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>Titre de l'offre</th>
        <th>Secteur</th>
        <th>Date de candidature</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['titre'] ?></td>
            <td><?= $row['secteur'] ?></td>
            <td><?= $row['date_candidature'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<div class="btn-retour-container">
    <a href="page_candidat.php" class="btn-retour">Retour à la page candidat</a>
</div>

<?php include 'footer.php'; ?>
