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

// Requête pour récupérer les candidats et leurs CV
$query = "
SELECT u.id, u.nom, u.prenom, o.titre, c.date_candidature, u.cv
FROM candidatures c
JOIN utilisateurs u ON c.utilisateur_id = u.id
JOIN offres_d_emploi o ON c.offre_id = o.id
WHERE o.recruteur_id = $recruteur_id
ORDER BY c.date_candidature DESC
";
$result = $conn->query($query);
?>

<h2>Liste des candidats postulés</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Offre</th>
        <th>Date de postulation</th>
        <th>CV</th>
        <th>Actions</th> <!-- Colonne pour les actions (Voir CV, Fixer entretien) -->
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['nom'] ?></td>
            <td><?= $row['prenom'] ?></td>
            <td><?= $row['titre'] ?></td>
            <td><?= $row['date_candidature'] ?></td>
            <td>
                <?php if (!empty($row['cv'])): ?>
                    <!-- Lien pour voir le CV -->
                    <a href="voir_cv.php?utilisateur_id=<?= $row['id'] ?>" target="_blank">Voir le CV</a>
                <?php else: ?>
                    Pas de CV
                <?php endif; ?>
            </td>
            <td>
                <!-- Lien pour fixer un entretien -->
                <a href="fixer_entretien.php?utilisateur_id=<?= $row['id'] ?>">Fixer un entretien</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<div class="btn-retour-container">
    <a href="page_recruteur.php" class="btn-retour">Retour à l'espace recruteur</a>
</div>

<?php include 'footer.php'; ?>

