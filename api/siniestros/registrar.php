<?php
require '../config/db.php';

$id = $_POST['id_poliza'];
$desc = $_POST['descripcion'];

$sql = "INSERT INTO siniestros (id_poliza,fecha,descripcion,estado)
VALUES ('$id',NOW(),'$desc','abierto')";

mysqli_query($conn,$sql);
header("Location: ../../views/siniestros_listado.php");
