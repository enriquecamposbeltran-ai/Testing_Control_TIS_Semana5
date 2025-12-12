<?php
require __DIR__ . '/../config/db.php';

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// VERIFICAR QUE LA BD ESTÁ CONECTADA
if (!$conn) {
    die("Error: No se pudo conectar a la base de datos.");
}

$sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("Error en la consulta: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($result);

if ($user && $user['password'] === $password) {
    header("Location: ../../views/dashboard.php");
} else {
    echo "Credenciales incorrectas";
}

