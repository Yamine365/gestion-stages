<?php
// Définition des variables de connexion à la base de données

$host = "localhost"; // Nom de l'hôte 
$user = "root"; // Nom d'utilisateur 
$pass = ""; // Mot de passe
$dbname = "gestion_stage"; // Nom de la base de données 

// Création d'une nouvelle connexion MySQLi (orientée objet)
$conn = new mysqli($host, $user, $pass, $dbname);

// Vérifie si la connexion a échoué
if ($conn->connect_error) {
    // En cas d'erreur, arrêter le script et afficher un message d'erreur
    die("Échec de la connexion : " . $conn->connect_error);
}

// Affichage et enregistrement de tous les types d'erreurs PHP
error_reporting(E_ALL); // Signale toutes les erreurs, avertissements et notices
ini_set('display_errors', 1); // Affiche les erreurs à l'écran (utile en développement)

?>