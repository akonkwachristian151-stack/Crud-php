<?php
include 'config.php';
if(isset($_POST['submit'])){

    $nom= $_POST['nom'];
    $postnom= $_POST['postnom'];
    $prenom= $_POST['prenom'];
    $email= $_POST['email'];
    $filiere= $_POST['filiere'];

    $sql = "INSERT INTO 
    etudiants(nom,postnom,prenom,email,filiere)
    VALUES('$nom','$postnom','$prenom','$email','$filiere')";

   mysqli_query($conn,$sql);
    header("Location:index.php");
   
   }

?>
<!DOCTYPE html>
<html>

<head>
    <title>Ajouter etudiant</title>
</head>

<body>

<h2>Ajouter etudiant</h2>

<form method="POST">

Nom<br>
<input type="text" name="nom" required><br><br>

Postnom<br>
<input type="text" name="postnom" required><br><br>

Prenom<br>
<input type="text" name="prenom" required><br><br>

Email<br>
<input type="text" name="email" required><br><br>

Filiere<br>
<input type="text" name="filiere" required><br><br>

<button type="submit"
name="submit">Enregistrer</button>

</form>

<br>

<a href="index.php">Retour</a>

</body>
</html>
