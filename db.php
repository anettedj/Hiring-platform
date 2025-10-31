<?php
$host = "localhost";         // Adresse du serveur (localhost = local)
$user = "root";              // Nom d'utilisateur MySQL (par défaut c'est "root" sous XAMPP)
$password = "";              // Mot de passe (vide par défaut sous XAMPP)
$dbname = "mon_site";        // Le nom de ta base de données

// Connexion à la base de données
$conn = mysqli_connect($host, $user, $password, $dbname);

// Vérification de la connexion
if (!$conn) {
    die("Échec de la connexion à la base de données : " . mysqli_connect_error());
}
?>
