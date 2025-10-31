<?php
session_start();
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruteur') {
    header('Location: connexion.php'); // Redirige l'utilisateur vers la page de connexion s'il n'est pas un recruteur
    exit;
}

if (isset($_GET['error']) && $_GET['error'] == 'champs') {
    echo '<p class="error-message">Veuillez remplir tous les champs du formulaire.</p>';
}
?>

<div class="abonnement">
    <h2>Formulaire d'abonnement</h2>

    <!-- Affichage du message d'erreur si nécessaire -->
    <?php
    if (isset($_GET['error']) && $_GET['error'] == 'paiement') {
        echo '<div class="error-message">Échec du paiement. Veuillez réessayer.</div>';
    }
    ?>

    <form action="traitement_paiement.php" method="post">
        <!-- Choix de la durée d'abonnement -->
        <label for="duree">Choisissez la durée de votre abonnement :</label>
        <select name="duree" id="duree" required>
            <option value="1">1 mois</option>
            <option value="3">3 mois</option>
            <option value="6">6 mois</option>
            <option value="12">12 mois</option>
        </select>

        <!-- Calcul du prix -->
        <label for="prix">Prix :</label>
        <input type="text" id="prix" name="prix" value="200000 FCFA" readonly><br><br>


        <!-- Champ pour entrer les informations de la carte -->
        <label for="num_carte">Numéro de carte :</label>
        <input type="tel" id="num_carte" name="num_carte" pattern="\d{16}" placeholder="Entrez un numéro de carte valide (16 chiffres)" required><br><br>


        <!-- Champ pour entrer la date d'expiration -->
        <label for="expiration">Date d'expiration :</label>
        <input type="month" name="expiration" id="expiration" required>

        <!-- Champ pour entrer le code de sécurité -->
        <label for="code_securite">Code de sécurité (CVV) :</label>
        <input type="text" name="code_securite" id="code_securite" placeholder="CVV" required>

        <!-- Bouton de paiement -->
        <button type="submit">Payer</button>
    </form>
</div>


<!-- Script JavaScript pour calculer le prix -->
<script>
   document.addEventListener('DOMContentLoaded', function() {
    // Fonction pour calculer le prix en fonction de la durée
    function calculerPrix() {
        var duree = document.getElementById("duree").value; // Récupérer la durée choisie
        var prix = duree * 200000; // Calculer le prix
        document.getElementById("prix").value = prix + " FCFA"; // Afficher le prix avec "FCFA"
    }

    // Attacher l'événement onchange à l'élément select
    document.getElementById("duree").addEventListener("change", calculerPrix);
});

</script>
<?php
include 'footer.php';
?>
