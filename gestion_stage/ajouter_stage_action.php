<?php
// Connexion à la base de données
include 'config.php';

// Vérifie si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des champs du formulaire
    $type = $_POST['type'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $responsable = $_POST['responsable'];
    $id_etu= $_POST['id_etu'];
    $id_entre = $_POST['id_entre'];

    if (empty($type) || empty($id_etu) || empty($id_entre) || empty($date_debut) || empty($date_fin) || empty($responsable)) {
        echo"Tous les champs sont obligatoires";
        exit;
    }

    // 
    $req = "INSERT INTO stage (type, date_debut, date_fin, responsable,id_etu, id_entre)
    VALUES ('$type' , '$date_debut', '$date_fin', '$responsable', $id_etu, $id_entre)";
    
    if (mysqli_query($conn, $req)) {
        header("Location: liste_stage.php");
        exit;
    }else{
        echo "<p>Stage ajouté avec succès !</p>";
        echo "<a href='liste_stage.php'>Voir la liste des stages</a>";
    }
}
?>
    