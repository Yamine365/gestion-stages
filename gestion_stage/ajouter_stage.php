<?php
include 'config.php';
$req="SELECT id_etu , nom , prenom from etudiant";
$res=mysqli_query($conn ,$req); 
$req1="SELECT id_entre , nom from entreprise";
$res1=mysqli_query($conn ,$req1); 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Stage</title>
</head>
<body>
    <h2>Ajouter un nouveau stage</h2>
    <style>h2 {color:red}</style>
    <form action="ajouter_stage_action.php" method="post">
        <label>Type de stage:</label>
        <select name="type" required>
            <option value="initiation">Initiation</option>
            <option value="perfectionnement">Perfectionnement</option>
        </select><br><br>
        <label>Étudiant:</label>
        <select name="id_etu" required>
            <?php while($row = mysqli_fetch_assoc($res)) 
            { 
            ?>
                <option value="<?= $row['id_etu'] ?>"><?= $row['nom'] . " " . $row['prenom'] ?></option>
            <?php 
            } 
            ?>
        </select><br><br>
        <label>Entreprise:</label>
        <select name="id_entre" required>
            <?php while($row = mysqli_fetch_assoc($res1)) 
            { 
            ?>
                <option value="<?= $row['id_entre'] ?>"><?= $row['nom']?></option>
            <?php 
            } 
            ?>
        </select><br><br>
        <label>Date début:</label>
        <input type="date" name="date_debut" required><br><br>

        <label>Date fin:</label>
        <input type="date" name="date_fin" required><br><br>

        <label>Responsable:</label>
        <input type="text" name="responsable" required><br><br>

        <input type="submit" value="Enregistrer">
</body>
</html>