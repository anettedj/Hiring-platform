<?php
session_start();
include 'header.php';

// Gestion des messages d'erreur
if (isset($_GET['error'])) {
    echo "<p style='color:red;'>";
    switch ($_GET['error']) {
        case 'email_existe':
            echo "L'email existe déjà, veuillez en choisir un autre.";
            break;
        case 'role_invalide':
            echo "Le rôle sélectionné est invalide.";
            break;
        case 'erreur_serveur':
            echo "Une erreur serveur s'est produite. Veuillez réessayer plus tard.";
            break;
        case 'erreur_insertion':
            echo "Erreur lors de l'inscription. Veuillez réessayer.";
            break;
        case 'method_non_autorisee':
            echo "Méthode non autorisée.";
            break;
        case 'email_invalide':
            echo "L'email saisi est invalide.";
            break;
        case 'champs_manquants':
            echo "Veuillez remplir tous les champs obligatoires.";
            break;
        case 'champs_recruteur_manquants':
            echo "Veuillez remplir les champs pour recruteur (nom de l'entreprise et secteur d'activité).";
            break;
        default:
            echo "Une erreur inconnue s'est produite.";
    }
    echo "</p>";
}
?>

<div class="formulaire">
    <?php
    // Vérification si l'inscription a réussi
    if (isset($_GET['inscription']) && $_GET['inscription'] == 'success') {
        echo "<p>Inscription réussie, bienvenue !</p>";
    }
    ?>

    <h2>Inscription</h2>
    <form action="traitement_inscription.php" method="post">
        <!-- Champ Nom -->
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" required><br>

        <!-- Champ Prénom -->
        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" id="prenom" placeholder="Entrez votre prenom" required><br>

        <!-- Champ Email -->
        <label for="email">Email :</label>
        <input type="email" name="email" id="email" placeholder="Entrez votre email" required><br>

        <!-- Champ Mot de passe -->
        <label for="motdepasse">Mot de passe :</label>
        <input type="password" name="mot_de_passe" id="motdepasse" placeholder="Entrez votre mot de passe" required><br>

        <!-- Choix du rôle avec des boutons radio -->
        <label for="role">Je suis :</label><br>
        <input type="radio" id="candidat" name="role" value="candidat" required>
        <label for="candidat">Candidat</label><br>
        <input type="radio" id="recruteur" name="role" value="recruteur" required>
        <label for="recruteur">Recruteur</label><br>

        <!-- Champs pour le recruteur (affichés uniquement si recruteur est sélectionné) -->
        <div id="recruteurFields" style="display:none;">
            <label for="nom_entreprise">Nom de l'entreprise :</label>
            <input type="text" name="nom_entreprise" id="nom_entreprise" placeholder="Entrez le nom de l'entreprise"><br>

            <label for="secteur_activite">Secteur d'activité :</label>
            <input type="text" name="secteur_activite" id="secteur_activite" placeholder="Entrez le secteur d'activité"><br>
        </div>

        <button type="submit">S'inscrire</button>
    </form>

    <?php
    // Si l'inscription est réussie, afficher le bouton "Continuer"
    if (isset($_GET['inscription']) && $_GET['inscription'] == 'success') {
        echo '<a href="index.php" class="continuer-btn">Continuer</a>';
    }
    ?>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const recruteurRadio = document.getElementById('recruteur');
    const recruteurFields = document.getElementById('recruteurFields');
    const candidatRadio = document.getElementById('candidat');
    const nomEntrepriseInput = document.getElementById('nom_entreprise');
    const secteurActiviteInput = document.getElementById('secteur_activite');

    // Afficher les champs si "recruteur" est sélectionné
    recruteurRadio.addEventListener("change", function() {
        if (this.checked) {
            recruteurFields.style.display = "block";
            nomEntrepriseInput.setAttribute('required', 'required');
            secteurActiviteInput.setAttribute('required', 'required');
        }
    });

    // Cacher les champs si "candidat" est sélectionné
    candidatRadio.addEventListener("change", function() {
        if (this.checked) {
            recruteurFields.style.display = "none";
            nomEntrepriseInput.removeAttribute('required');
            secteurActiviteInput.removeAttribute('required');
        }
    });
});
</script>

<?php include 'footer.php'; ?>