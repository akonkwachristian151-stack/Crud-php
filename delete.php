<?php
include 'config.php';
if(isset($_GET['id'])){
$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM etudiants
WHERE id=$id");

mysqli_query($conn, "SET @count = 0;
UPDATE etudiants set id = @count:= @count +1;");

mysqli_query($conn, "ALTER TABLE etudiants AUTO_INCREMENT =1");

header("Location:index.php");
}

?>
