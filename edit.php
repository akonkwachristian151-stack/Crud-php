<?php
include 'config.php';

$id =$_GET['id'];
$sql="SELECT * FROM etudiants WHERE id =$id";
$result = mysqli_query($conn,$sql);
 
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Modifier etudiant</title>
</head>
<body>

<h2>Modifier etudiant</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?php
    echo $row['id']; ?>">
Nom<br>
<input type="text" name="nom" value="<?php
    echo $row['nom']; ?>"><br><br>

Postnom<br>
<input type="text" name="postnom" value="<?php
    echo $row['postnom']; ?>"><br><br>

prenom<br>
<input type="text" name="prenom" value="<?php
    echo $row['prenom']; ?>"><br><br>

Email<br>
<input type="text" name="email" value="<?php
    echo $row['email']; ?>"><br><br>

 Filiere<br>
<input type="text" name="filiere" value="<?php
    echo $row['filiere']; ?>"><br><br>
    <button type="submit"
     name="update">Modifier etudiant</button>

</form>
<a href="index.php">Retour a la liste</a>
