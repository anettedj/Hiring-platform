<?php
session_start();
include 'db.php';

// Activer l'affichage des erreurs pour le débogage (à supprimer en production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération et validation des données
    $nom = htmlspecialchars(trim($_POST['nom']));
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $mot_de_passe = $_POST['mot_de_passe'];
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';

    // Validation des champs obligatoires
    if (!$email) {
        header('Location: inscription.php?error=email_invalide');
        exit;
    }
    if (empty($nom) || empty($prenom) || empty($mot_de_passe) || empty($role)) {
        header('Location: inscription.php?error=champs_manquants');
        exit;
    }

    // Validation du role
    if (!in_array($role, ['candidat', 'recruteur'])) {
        header('Location: inscription.php?error=role_invalide');
        exit;
    }

    // Validation des champs pour recruteur
    if ($role == 'recruteur') {
        $nom_entreprise = htmlspecialchars(trim($_POST['nom_entreprise']));
        $secteur_activite = htmlspecialchars(trim($_POST['secteur_activite']));
        if (empty($nom_entreprise) || empty($secteur_activite)) {
            header('Location: inscription.php?error=champs_recruteur_manquants');
            exit;
        }
    }

    // Vérification si l'email existe déjà dans utilisateurs ou recruteurs
    $query_check = "SELECT email FROM utilisateurs WHERE email = ? UNION SELECT email FROM recruteurs WHERE email = ?";
    if ($stmt_check = $conn->prepare($query_check)) {
        $stmt_check->bind_param("ss", $email, $email);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        if ($result_check->num_rows > 0) {
            $stmt_check->close();
            header('Location: inscription.php?error=email_existe');
            exit;
        }
        $stmt_check->close();
    } else {
        error_log("Erreur de préparation de la vérification email : " . $conn->error);
        header('Location: inscription.php?error=erreur_serveur');
        exit;
    }

    // Hachage du mot de passe
    $mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    // Insertion selon le role
    if ($role == 'candidat') {
        // Insertion dans la table utilisateurs
        $query = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, date_creation, role, cv) VALUES (?, ?, ?, ?, NOW(), ?, NULL)";
        if ($stmt = $conn->prepare($query)) {
            $stmt->bind_param("sssss", $nom, $prenom, $email, $mot_de_passe_hache, $role);
            if ($stmt->execute()) {
                $user_id = $stmt->insert_id;
                $_SESSION['user_id'] = $user_id;
                $_SESSION['email'] = $email;
                $_SESSION['role'] = $role;
                $stmt->close();
                header('Location: page_candidat.php');
                exit;
            } else {
                error_log("Erreur d'insertion utilisateur : " . $stmt->error);
                $stmt->close();
                header('Location: inscription.php?error=erreur_insertion');
                exit;
            }
        } else {
            error_log("Erreur de préparation de l'insertion utilisateur : " . $conn->error);
            header('Location: inscription.php?error=erreur_serveur');
            exit;
        }
    } elseif ($role == 'recruteur') {
        // Insertion dans la table recruteurs
        $query = "INSERT INTO recruteurs (nom_entreprise, email, mot_de_passe, secteur_activite, date_inscription, date_abonnement, fin_abonnement) VALUES (?, ?, ?, ?, NOW(), NULL, NULL)";
        if ($stmt = $conn->prepare($query)) {
            $stmt->bind_param("ssss", $nom_entreprise, $email, $mot_de_passe_hache, $secteur_activite);
            if ($stmt->execute()) {
                $recruteur_id = $stmt->insert_id;
                $_SESSION['user_id'] = $recruteur_id;
                $_SESSION['email'] = $email;
                $_SESSION['role'] = $role;
                $stmt->close();
                header('Location: abonnement_recruteur.php');
                exit;
            } else {
                error_log("Erreur d'insertion recruteur : " . $stmt->error);
                $stmt->close();
                header('Location: inscription.php?error=erreur_insertion');
                exit;
            }
        } else {
            error_log("Erreur de préparation de l'insertion recruteur : " . $conn->error);
            header('Location: inscription.php?errorص=erreur_serveur');
            exit;
        }
    }
} else {
    header('Location: inscription.php?error=method_non_autorisee');
    exit;
}

$conn->close();
?>

