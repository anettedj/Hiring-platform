<?php
include 'db.php'; 
session_start();

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Récupérer les données du formulaire
    $email = htmlspecialchars($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $query = "SELECT u.id, u.mot_de_passe, u.role, r.fin_abonnement 
              FROM utilisateurs u
              LEFT JOIN recruteurs r ON u.id = r.id  -- Assurons-nous que la clé étrangère soit 'id'
              WHERE u.email = ?";
    
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        // Vérifier si l'email existe dans la base de données
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $mot_de_passe_hash, $role, $fin_abonnement);
            $stmt->fetch();
            
            // Vérifier le mot de passe
            if (password_verify($mot_de_passe, $mot_de_passe_hash)) {
                // Si le mot de passe est correct, démarrer la session et rediriger l'utilisateur
                $_SESSION['user_id'] = $id;
                $_SESSION['role'] = $role;
                
                // Vérifier si le recruteur a un abonnement valide
                if ($role == 'recruteur') {
                    if ($fin_abonnement && new DateTime() > new DateTime($fin_abonnement)) {
                        // Si l'abonnement est expiré, rediriger vers la page d'abonnement
                        header('Location: abonnement_recruteur.php');
                        exit;
                    } else {
                        header('Location: page_recruteur.php');
                        exit;
                    }
                } elseif ($role == 'candidat') {
                    header('Location: page_candidat.php');
                    exit;
                }
            } else {
                // Si le mot de passe est incorrect
                header('Location: connexion.php?error=motdepasse');
                exit;
            }
        } else {
            // Si l'email n'existe pas dans la base de données
            header('Location: connexion.php?error=email');
            exit;
        }
        $stmt->close();
    } else {
        echo "Erreur lors de la connexion à la base de données.";
    }
}

// Fermer la connexion à la base de données
$conn->close();
?>

