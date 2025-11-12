<?php
// Connexion ll bd
include 'config.php';

// Récupération l'id mta stage
$id_stage = $_GET['id'];

// Requête bch njibou les données mta stage
$req = "SELECT * FROM stage WHERE id_stage = $id_stage ";
$res=mysqli_query($conn ,$req);
// Récupérer el données mta stage
$stage = mysqli_fetch_assoc($res);
$type = $stage['type']; //'initiation' ou 'perfectionnement'
// njibou les étudiants
$resetu = mysqli_query($conn, "SELECT * FROM etudiant");
// njibou les entreprises
$resentre = mysqli_query($conn, "SELECT * FROM entreprise");
$responsable= $stage['responsable'];
$date_debut = $stage['date_debut'];
$date_fin = $stage['date_fin'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modifier un Stage</title>
</head>
<body>
<h2 >Modifier un Stage</h2>
<style>
    h2{color: red}
</style>
<form action="modifier_stage_action.php" method="POST">
<input type="hidden" name="id_stage" value="<?php echo $stage['id_stage']; ?>">
<label for="type">Type de stage</label>
<select name="type" id="type">
    <option value="initiation" <?= ($type == 'initiation') ? 'selected' : ''; ?>>Initiation</option>
    <option value="perfectionnement" <?= ($type == 'perfectionnement') ? 'selected' : ''; ?>>Perfectionnement</option>
</select>

<label>Étudiant :</label>
<select name="id_etu" required>
<?php while ($etudiant = mysqli_fetch_assoc($resetu)) { ?>
    <option value="<?php echo $etudiant['id_etu']; ?>"
    <?php if ($etudiant['id_etu'] == $stage['id_etu']) echo 'selected'; ?>>
    <?php echo $etudiant['nom'] . ' ' . $etudiant['prenom']; ?>
    </option>
    <?php } ?>
</select><br><br>

<label>Entreprise :</label>
<select name="id_entre" required>
<?php while ($entreprise = mysqli_fetch_assoc($resentre)) { ?>
    <option value="<?php echo $entreprise['id_entre']; ?>" 
    <?php if ($entreprise['id_entre'] == $stage['id_entre']) echo 'selected'; ?>>
    <?php echo $entreprise['nom']; ?>
    </option>
    <?php } ?>
</select><br><br>

<label for="responsable">Responsable</label>
<input type="text" name="responsable" id="responsable" value="<?= $responsable ?>" required>

<label for="date_debut">Date de début</label>
<input type="date" name="date_debut" id="date_debut" value="<?= $date_debut ?>" required><br><br>

<label for="date_fin">Date de fin</label>
<input type="date" name="date_fin" id="date_fin" value="<?= $date_fin ?>" required><br><br>
<input type="submit" value="Enregistrer">
            
</form>
</body>
</html>
