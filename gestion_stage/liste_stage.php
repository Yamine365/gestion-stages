<?php
// Connexion à la base de données
include 'config.php';

$req= "SELECT stage.id_stage, stage.type, stage.date_debut, stage.date_fin, stage.responsable,
etudiant.nom, etudiant.prenom, etudiant.classe, etudiant.parcours,
entreprise.nom AS nom_entreprise
FROM stage
JOIN etudiant ON stage.id_etu = etudiant.id_etu
JOIN entreprise ON stage.id_entre = entreprise.id_entre";
$res=mysqli_query($conn ,$req);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Liste des Stages</title>
</head>
<body>
<h2 >Liste des Stages</h2>
<style>
    h2{color: red}
</style>
<table>
<style>
    table { border-collapse: collapse; width: 90%; margin: 20px auto; }
    th, td { border: 1px solid }
</style>
    <tr>
    <th>Type</th>
    <th>Date Début</th>
    <th>Date Fin</th>
    <th>Responsable</th>
    <th>Étudiant</th>
    <th>Classe</th>
    <th>Parcours</th>
    <th>Entreprise</th>
    </tr>
    <?php 
    while ($row = mysqli_fetch_assoc($res)) 
      { 
    ?>
        <tr>
        <td><?= $row['type'] ?></td>
        <td><?= $row['date_debut'] ?></td>
        <td><?= $row['date_fin'] ?></td>
        <td><?= $row['responsable'] ?></td>
        <td><?= $row['nom'] . " " . $row['prenom'] ?></td>
        <td><?= $row['classe'] ?></td>
        <td><?= $row['parcours'] ?></td>
        <td><?= $row['nom_entreprise'] ?></td>
        <td><a href="modifier_stage.php?id=<?php echo $row['id_stage']; ?>"><button>Modifier</button></a>
        <a href="supprimer_stage.php?id=<?php echo $row['id_stage']; ?>"><button onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce stage ?')">Supprimer</button></a></td>
      </tr>
    <?php
    }
    ?>
</body>
</html>  
