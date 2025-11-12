<?php
// Démarre la session PHP pour conserver les données utilisateur
session_start();

// Inclusion du fichier de configuration de la base de données
include 'config.php';

// Vérifie si le formulaire a été soumis avec la méthode POST et que l'email est présent
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupère les données envoyées via le formulaire
    $login = $_POST['login'];
    $mdp = $_POST['mdp'];

    // Vérifie que le mot de passe saisi correspond au hash stocké
    if (password_verify($mdp, $hashed_password)) {

        // Vérifie si le compte est actif ou s’il s’agit d’un administrateur
        if ($statut == 'actif' || $type == 'admin') {
            // Enregistre les informations de session pour l'utilisateur connecté
            $_SESSION['login'] = $login;
            $_SESSION['mdp'] = $mdp;
        }
    }
    if (!isset($_SESSION['login'])) {
        // L’utilisateur n’est pas connecté, on le redirige vers la page de login
        header("Location: login.php");
        exit;
        }
        
}