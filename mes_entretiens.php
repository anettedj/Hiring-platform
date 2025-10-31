<?php
session_start();
include 'header.php';
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidat') {
    header('Location: connexion.php');
    exit;
}

$candidat_id = $_SESSION['user_id'];

$query = $conn->prepare("
    SELECT e.id, e.date_entretien, e.heure_entretien, e.lieu, e.statut, o.titre, u.nom AS nom_recruteur, u.prenom AS prenom_recruteur
    FROM entretiens e
    JOIN offres_d_emploi o ON o.id = e.offre_id
    JOIN utilisateurs u ON u.id = o.recruteur_id
    WHERE e.utilisateur_id = ?
    ORDER BY e.date_entretien DESC
");
$query->bind_param("i", $candidat_id);
$query->execute();
$result = $query->get_result();
?>

<div class="container">
    <div class="sidebar">
        <h3>Menu</h3>
        <ul>
            <li><a href="page_candidat.php">Rechercher un emploi</a></li>
            <li><a href="mes_candidatures.php">Mes candidatures</a></li>
            <li><a href="page_candidat.php?voir=toutes">Voir toutes les offres</a></li>
            <li><a href="mes_entretiens.php">Mes entretiens</a></li>
        </ul>
    </div>

    <div class="content">
        <h2>Mes entretiens programmés</h2>
        <?php if ($result->num_rows > 0): ?>
            <table border="1" cellpadding="8">
                <tr>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Lieu</th>
                    <th>Offre</th>
                    <th>Recruteur</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['date_entretien'] ?></td>
                        <td><?= $row['heure_entretien'] ?></td>
                        <td><?= $row['lieu'] ?></td>
                        <td><?= $row['titre'] ?></td>
                        <td><?= $row['prenom_recruteur'] . ' ' . $row['nom_recruteur'] ?></td>
                        <td><?= ucfirst($row['statut']) ?></td>
                        <td>
                            <?php if ($row['statut'] === 'prévu'): ?>
                                <form action="traitement_statut_entretien.php" method="post" style="display:inline-block;">
                                    <input type="hidden" name="entretien_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="action" value="confirmé">
                                    <button type="submit">Confirmer</button>
                                </form>
                                <form action="traitement_statut_entretien.php" method="post" style="display:inline-block;">
                                    <input type="hidden" name="entretien_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="action" value="annulé">
                                    <button type="submit">Annuler</button>
                                </form>
                            <?php else: ?>
                                Aucune action
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>Aucun entretien programmé pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

<form action="deconnexion.php" method="post">
    <button type="submit" class="btn-deconnexion">Déconnexion</button>
</form>

<div class="btn-retour-container">
    <a href="page_candidat.php" class="btn-retour">Retour à la page candidat</a>
</div>

<link rel="stylesheet" href="style.css">

<?php include 'footer.php'; ?>
