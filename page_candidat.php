<?php
session_start();
include 'header.php';
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidat') {
    header('Location: connexion.php'); 
    exit;
}

?>

<div class="container">
    <div class="sidebar">
        <h3>Menu</h3>
        <ul>
            <li><a href="page_candidat.php">Rechercher un emploi</a></li>
            <li><a href="mes_candidatures.php">Mes candidatures</a></li>
            <li><a href="mes_entretiens.php">Mes entretiens</a></li>
            <li><a href="page_candidat.php?voir=toutes">Voir toutes les offres</a></li>
        </ul>
    </div>

    <div class="content">
        <h2 class="titre-emploi">
            Bienvenu à l'espace candidat! <br>
            <span class="sous-texte">Recherchez une offre d'emploi et tentez votre chance!</span>
         </h2>
        <p class="texte-secteur">Vous voulez les offres d'emplois disponible pour un domaine d'activité spécifique? faites la recherche dès maintenant</p>
        <form method="POST" action="page_candidat.php">
            <input type="text" name="secteur" placeholder="Tapez un secteur" required>
            <button type="submit">Rechercher</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['secteur'])) {
            $secteur = "%" . htmlspecialchars($_POST['secteur']) . "%";
            $query = $conn->prepare("SELECT id, titre, description, secteur FROM offres_d_emploi WHERE secteur LIKE ?");
            $query->bind_param("s", $secteur);
            $query->execute();
            $result = $query->get_result();

            echo "<h3>Résultats de la recherche :</h3>";

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='offre'>";
                    echo "<h4>" . htmlspecialchars($row['titre']) . "</h4>";
                    echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                    echo "<a href='postuler.php?id=" . $row['id'] . "'>Voir l’offre</a>";
                    echo "</div>";
                }
            } else {
                echo "<div class='message-no-offer'>
                        <span class='close-btn' onclick='this.parentElement.style.display=\"none\";'>&times;</span>
                        <p>Aucune offre trouvée pour ce secteur.</p>
                      </div>";
            }
        } elseif (isset($_GET['voir']) && $_GET['voir'] === 'toutes') {
            echo "<h3>Toutes les offres disponibles :</h3>";
            $query = "SELECT id, titre, description, secteur FROM offres_d_emploi";
            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                echo "<table class='offres-table'>";
                echo "<tr><th>Titre</th><th>Secteur</th><th>Description</th><th>Action</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['titre']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['secteur']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                    echo "<td><a href='postuler.php?id=" . $row['id'] . "'>Voir l'offre</a></td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='message-no-offer'>
                        <span class='close-btn' onclick='this.parentElement.style.display=\"none\";'>&times;</span>
                        <p>Aucune offre disponible.</p>
                      </div>";
            }
        }
        ?>
    </div>
</div>

<link rel="stylesheet" href="style.css">


<form action="deconnexion.php" method="post">
    <button type="submit" class="btn-deconnexion">Déconnexion</button>
</form>

<?php include 'footer.php'; ?>


