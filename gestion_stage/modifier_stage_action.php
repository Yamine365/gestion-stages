<?php
// Connexion à la base de données
include 'config.php';

// Vérifie si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des champs du formulaire
    $id_stage = $_POST['id_stage'];
    $type = $_POST['type'];
    $id_etu= $_POST['id_etu'];
    $id_entre = $_POST['id_entre'];
    $responsable = $_POST['responsable'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];

    $req = " UPDATE stage set
        type = '$type',
        date_debut = '$date_debut',
        date_fin = '$date_fin',
        responsable = '$responsable',
        id_etu = '$id_etu',
        id_entre = '$id_entre'
        WHERE id_stage = '$id_stage' ";
    
       if (mysqli_query($conn, $req)) {
        header("Location: liste_stage.php");
        exit;
    }else{
        echo "<p>Stage mise a jour !</p>";
        echo "<a href='liste_stage.php'>Voir la liste des stages</a>";
    }
}
?>