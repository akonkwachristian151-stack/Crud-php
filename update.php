<?php
include 'config.php';

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $postnom = $_POST['postnom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $filiere = $_POST['filiere'];

    $sql = "UPDATE etudiants SET 
    nom='$nom',
    postnom='$postnom',
    prenom='$prenom',
    email='$email',
    filiere='$filiere'
    WHERE id=$id";

    mysqli_query($conn,$sql);

    header("Location:index.php");

}
?>