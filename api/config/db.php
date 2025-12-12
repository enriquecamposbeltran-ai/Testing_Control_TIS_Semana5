<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sgp";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if(!$conn){
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
