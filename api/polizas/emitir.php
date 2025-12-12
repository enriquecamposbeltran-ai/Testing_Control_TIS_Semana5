<?php
require '../config/db.php';

$id_cliente = $_POST['id_cliente'];
$tipo = $_POST['tipo'];
$cobertura = $_POST['cobertura'];

$url = "http://localhost:5000/calculo";

$data = json_encode(['tipo'=>$tipo,'edad'=>35]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$prima = json_decode($response,true)['prima'];

$sql = "INSERT INTO polizas (id_cliente,tipo,cobertura,prima,fecha_emision)
VALUES ('$id_cliente','$tipo','$cobertura','$prima',NOW())";

mysqli_query($conn, $sql);
header("Location: ../../views/polizas_listado.php");
