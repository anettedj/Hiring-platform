<?php
session_start();
include 'header.php';
?>

<h2>Poster une offre</h2>
<form action="traitement_poster_offre.php" method="post">
    <label for="titre">Titre de l'offre :</label>
    <input type="text" name="titre" required>

    <label for="nom_poste">Nom du poste recherché :</label> <!-- 🔸 Nouveau champ ajouté -->
    <input type="text" name="nom_poste" required>

    <label for="description">Description :</label>
    <textarea name="description" required></textarea>

    <label for="lieu">Lieu :</label>
    <input type="text" name="lieu" required>

    <label for="secteur">Secteur :</label>
    <input type="text" name="secteur" required>


    <button type="submit">Publier</button>
</form>

<?php include 'footer.php'; ?>


