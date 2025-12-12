<?php include 'header.php'; ?>
<?php require '../api/config/db.php'; ?>
<div class="container">
<a class="btn" href="dashboard.php">Volver Panel Principal</a>
<a class="btn" href="clientes.php">Ir a Registrar Cliente</a>
</div>
<div class="container">
<h2>Listado de Clientes</h2>

<table border="1" width="100%">
<tr>
<th>ID</th><th>Nombre</th><th>RUT</th><th>Teléfono</th><th>Dirección</th></tr>

<?php
$res = mysqli_query($conn, "SELECT * FROM clientes");

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['nombre']}</td>
<td>{$row['rut']}</td>
<td>{$row['telefono']}</td>
<td>{$row['direccion']}</td>
</tr>";
}
?>
</table>

</div>


<?php include 'footer.php'; ?>
