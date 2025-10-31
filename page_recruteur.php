<?php
session_start();
include 'header.php';
// Vérifier si la session est active
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruteur') {
    header('Location: connexion.php');  // Rediriger si non connecté
    exit;
}
?>

<div class="recruteur-container">
    <aside class="recruteur-sidebar">
        <h3>Espace Recruteur</h3>
        <ul>
            <li><a href="poster_offre.php">➕ Poster une offre</a></li>
            <li><a href="supprimer_offre.php">🗑️ Supprimer une offre</a></li>
            <li><a href="voir_candidats.php">👥 Voir les candidats</a></li>
            <li><a href="voir_entretiens.php">📅 Voir mes entretiens</a></li>
        </ul>
    </aside>

    <main class="recruteur-content">
        <h2>Bienvenue dans votre espace recruteur</h2>
        <p>Consultez les CV de vos candidats pour fixer un rendez-vous pour l’entretien.
           Vous pouvez aussi gérer vos offres à tout moment.</p>
        <img src="uploads/recruteur.png" alt="Espace recruteur">
        <p id="merci-message">Merci pour votre confiance!</p>
    </main>
</div>

<form action="deconnexion.php" method="post">
    <button type="submit" class="btn-deconnexion">Déconnexion</button>
</form>


<?php include 'footer.php'; ?>
