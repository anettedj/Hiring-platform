<?php
session_start();
include 'header.php';
include 'db.php';

// Vérification de session
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidat') {
    header("Location: connexion.php");
    exit;
}

$utilisateur_id = $_SESSION['user_id'];
$offre_id = $_GET['id'] ?? null;

if (!$offre_id) {
    echo "<p style='color: red;'>Aucune offre sélectionnée.</p>";
    include 'footer.php';
    exit;
}

// Récupérer les détails de l'offre avec le nom de l'entreprise du recruteur
$query = $conn->prepare("
    SELECT o.*, r.nom_entreprise 
    FROM offres_d_emploi o
    JOIN recruteurs r ON o.recruteur_id = r.id
    WHERE o.id = ?
");
$query->bind_param("i", $offre_id);
$query->execute();
$result = $query->get_result();
$offre = $result->fetch_assoc();

if (!$offre) {
    echo "<p style='color: red;'>Offre introuvable.</p>";
    include 'footer.php';
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['cv'])) {
    // Vérifier s’il a déjà postulé
    $verif = $conn->prepare("SELECT id FROM candidatures WHERE utilisateur_id = ? AND offre_id = ?");
    $verif->bind_param("ii", $utilisateur_id, $offre_id);
    $verif->execute();
    $verif->store_result();

    if ($verif->num_rows > 0) {
        echo "<p style='color: red;'>Vous avez déjà postulé à cette offre.</p>";
    } else {
        $cv = $_FILES['cv'];
        $target_dir = "uploads/";
        $allowed_types = [
            'application/pdf', // PDF
            'application/msword', // .doc
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' // .docx
        ];
        $max_size = 5 * 1024 * 1024; // 5 Mo maximum

        // Vérifications du fichier
        if ($cv['error'] !== UPLOAD_ERR_OK) {
            echo "<p style='color: red;'>Erreur lors de l'upload du fichier.</p>";
        } elseif ($cv['size'] > $max_size) {
            echo "<p style='color: red;'>Le fichier est trop volumineux (max 5 Mo).</p>";
        } elseif (!in_array($cv['type'], $allowed_types)) {
            echo "<p style='color: red;'>Seuls les fichiers PDF, DOC et DOCX sont acceptés.</p>";
        } else {
            // Vérifier si le dossier Uploads/ existe et est inscriptible
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            if (!is_writable($target_dir)) {
                echo "<p style='color: red;'>Le dossier uploads/ n'est pas accessible en écriture.</p>";
            } else {
                $cv_name = time() . "_" . basename($cv["name"]);
                $target_file = $target_dir . $cv_name;

                if (move_uploaded_file($cv["tmp_name"], $target_file)) {
                    // Stocker uniquement le nom du fichier dans la base
                    $cv_path = $cv_name;

                    // Mettre à jour le CV
                    $update = $conn->prepare("UPDATE utilisateurs SET cv = ? WHERE id = ?");
                    $update->bind_param("si", $cv_path, $utilisateur_id);
                    if ($update->execute()) {
                        // Enregistrer la candidature
                        $insert = $conn->prepare("INSERT INTO candidatures (utilisateur_id, offre_id, date_candidature) VALUES (?, ?, NOW())");
                        $insert->bind_param("ii", $utilisateur_id, $offre_id);
                        if ($insert->execute()) {
                            echo "<p style='color: green;'>CV téléchargé et candidature soumise avec succès !</p>";
                        } else {
                            echo "<p style='color: red;'>Erreur lors de l'enregistrement de la candidature.</p>";
                            error_log("Erreur insertion candidature : " . $insert->error);
                        }
                        $insert->close();
                    } else {
                        echo "<p style='color: red;'>Erreur lors de la mise à jour du CV.</p>";
                        error_log("Erreur mise à jour CV : " . $update->error);
                    }
                    $update->close();
                } else {
                    echo "<p style='color: red;'>Erreur lors de l'upload du fichier.</p>";
                }
            }
        }
    }
    $verif->close();
}
?>

<h2>Détails de l'offre</h2>
<div class="offre-details">
    <p><strong>Titre :</strong> <?= htmlspecialchars($offre['titre']) ?></p> 
    <p><strong>Description :</strong> <?= htmlspecialchars($offre['description']) ?></p>
    <p><strong>Secteur :</strong> <?= htmlspecialchars($offre['secteur']) ?></p>
    <p><strong>Nom de l'entreprise :</strong> <?= htmlspecialchars($offre['nom_entreprise']) ?></p>
</div>

<h3>Postuler</h3>
<form action="postuler.php?id=<?= htmlspecialchars($offre_id) ?>" method="POST" enctype="multipart/form-data">
    <label for="cv">Télécharger votre CV (PDF, DOC, DOCX, max 5 Mo) :</label>
    <input type="file" name="cv" id="cv" accept=".pdf,.doc,.docx" required>
    <button type="submit">Postuler</button>
</form>

<script>
document.getElementById('cv').addEventListener('change', function() {
    const file = this.files[0];
    const maxSize = 5 * 1024 * 1024; // 5 Mo
    const allowedTypes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];
    if (file && !allowedTypes.includes(file.type)) {
        alert('Seuls les fichiers PDF, DOC et DOCX sont acceptés.');
        this.value = '';
    } else if (file && file.size > maxSize) {
        alert('Le fichier est trop volumineux (max 5 Mo).');
        this.value = '';
    }
});
</script>

<div class="btn-retour-container">
    <a href="page_candidat.php" class="btn-retour">Retour</a>
</div>

<?php include 'footer.php'; ?>