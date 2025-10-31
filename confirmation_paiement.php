<?php
session_start();
include 'header.php';
?>

<div class="confirmation-paiement">
    <h2>Confirmation de votre paiement</h2>

    <div class="recapitulatif">
        <h3>Récapitulatif du paiement</h3>
        <p><strong>Durée de l'abonnement :</strong> <?php echo $_SESSION['duree']; ?> mois</p>
        <p><strong>Montant payé :</strong> <?php echo $_SESSION['montant']; ?> FCFA</p>
        <p><strong>Date du paiement :</strong> <?php echo date('d-m-Y'); ?></p>
    </div>

    <a href="page_recruteur.php" class="retour-bouton">Aller à l'espace recruteur</a>

    <?php
    // Message d'erreur s'il y en a
    if (isset($_GET['error']) && $_GET['error'] == 'paiement') {
        echo '<div class="error-message">Échec du paiement. Veuillez réessayer.</div>';
    }
    ?>
</div>

<?php
include 'footer.php';
?>

