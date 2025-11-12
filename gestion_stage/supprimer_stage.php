<?php
// Connexion ll bd
include 'config.php';

// Récupération l'id mta stage
$id_stage = $_GET['id'];

$req="DELETE FROM stage WHERE id_stage = '$id_stage' ";

if (mysqli_query($conn, $req)) {
    echo"nombre de lignes supprimes", mysqli_affected_rows($conn);
    header("Location: liste_stage.php");
    exit;
}else{
    echo "<a href='liste_stage.php'>Voir la liste des stages</a>";
}
?>
