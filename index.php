<?php
include 'config.php';
$sql ="SELECT * FROM etudiants";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>CRUD PHP</title>
</head>

<body>

<h2>Liste des etudiants</h2>

<a href="create.php">Ajouter un etudiant</a>
<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Postnom</th>
    <th>Prenom</th>
    <th>Email</th>
    <th>Filiere</th>
    <th>Action</th>
</tr>
<?php

while($row= mysqli_fetch_assoc($result)){
    ?>

    <tr>

    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['nom']; ?></td>
    <td><?php echo $row['postnom']; ?></td>
    <td><?php echo $row['prenom']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['filiere']; ?></td>
    <td>

    <a href="edit.php?id=<?php echo $row['id']; ?>">Modifier</a>

    <a href="delete.php?id=<?php echo $row['id']; ?>"onclick="return confirm('Supprimer cet etudiant ?')">Supprimer</a>

</td>
</tr>
<?php
 } 
 ?>

</table>
</body>
</html>

