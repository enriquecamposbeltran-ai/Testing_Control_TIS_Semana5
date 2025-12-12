<?php
require '../config/db.php';

$nombre = $_POST['nombre'];
$rut = $_POST['rut'];
$dir = $_POST['direccion'];
$fono = $_POST['telefono'];

$sql = "INSERT INTO clientes (nombre, rut, direccion, telefono)
VALUES ('$nombre','$rut','$dir','$fono')";

mysqli_query($conn, $sql);

header("Location: ../../views/clientes_listado.php");
