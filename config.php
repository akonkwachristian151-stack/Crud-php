<?php
$host="localhost";
$user="root";
$password="";
$dbnane="crud_php";

$conn = mysqli_connect("localhost","root","","crud_php");
if(!$conn) {
    die("connexion echouee");
    
}
?>