<?php
require '../config/db.php';

$id = $_POST['id_poliza'];
$monto = $_POST['monto'];
$metodo = $_POST['metodo'];

$sql = "INSERT INTO pagos (id_poliza,monto,fecha_pago,metodo_pago)
VALUES ('$id','$monto',NOW(),'$metodo')";

mysqli_query($conn,$sql);
header("Location: ../../views/pagos_listado.php");
