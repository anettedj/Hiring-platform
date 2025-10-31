<?php include 'header.php'; ?>

<div class="formulaire">
    <h2>Connexion</h2>
      <!-- Affichage des erreurs -->
      <?php
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 'email') {
            echo "<p style='color:red;'>L'email que vous avez entré n'existe pas.</p>";
        } elseif ($_GET['error'] == 'mot_de_passe') {
            echo "<p style='color:red;'>Le mot de passe est incorrect.</p>";
        }
    }
    ?>
    <form action="traitement_connexion.php" method="post">
        <!-- Email -->
        <label for="email">Email :</label>
        <input type="email" name="email" id="email" placeholder="Entrez votre email" required><br>

        <!-- Mot de passe -->
        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" name="mot_de_passe" id="motdepasse" placeholder="Entrez votre mot de passe" required><br>

        <button type="submit">Se connecter</button>
    </form>

    <?php
    if (isset($_GET['erreur'])) {
        echo "<p style='color: red;'>Email ou mot de passe incorrect.</p>";
    }
    ?>
</div>

<?php include 'footer.php'; ?>

