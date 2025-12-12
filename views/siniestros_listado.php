<?php include 'header.php'; ?>
<?php require '../api/config/db.php'; ?>

<div class="container">
<a class="btn" href="dashboard.php">Volver Panel Principal</a>
</div>

<div class="container">
<h2>Siniestros Registrados</h2>

<table border="1" width="100%">
<tr>
<th>ID</th><th>Póliza</th><th>Fecha</th><th>Descripción</th><th>Estado</th></tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM siniestros");

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['id_poliza']}</td>
<td>{$row['fecha']}</td>
<td>{$row['descripcion']}</td>
<td>{$row['estado']}</td>
</tr>";
}
?>
</table>

</div>

<?php include 'footer.php'; ?>
