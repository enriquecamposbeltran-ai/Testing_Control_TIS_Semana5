<?php include 'header.php'; ?>
<?php require '../api/config/db.php'; ?>

<div class="container">
<a class="btn" href="dashboard.php">Volver Panel Principal</a>
<a class="btn" href="registrar_pago.php">Ir a Registrar Pago</a>
</div>

<div class="container">
<h2>Pagos Registrados</h2>

<table border="1" width="100%">
<tr>
<th>ID</th><th>Póliza</th><th>Monto</th><th>Fecha</th><th>Método</th></tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM pagos");

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['id_poliza']}</td>
<td>{$row['monto']}</td>
<td>{$row['fecha_pago']}</td>
<td>{$row['metodo_pago']}</td>
</tr>";
}
?>
</table>

</div>

<?php include 'footer.php'; ?>
