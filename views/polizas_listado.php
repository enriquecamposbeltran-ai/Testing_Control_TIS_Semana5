<?php include 'header.php'; ?>
<?php require '../api/config/db.php'; ?>

<div class="container">
<a class="btn" href="dashboard.php">Volver Panel Principal</a>
<a class="btn" href="emitir_polizas.php">Ir a Emitir Póliza</a>
</div>

<div class="container">
<h2>Pólizas Emitidas</h2>

<table border="1" width="100%">
<tr>
<th>ID</th><th>Cliente</th><th>Tipo</th><th>Prima</th><th>Estado</th></tr>

<?php
$sql = "SELECT p.*, c.nombre FROM polizas p
JOIN clientes c ON p.id_cliente=c.id";

$res = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['nombre']}</td>
<td>{$row['tipo']}</td>
<td>{$row['prima']}</td>
<td>{$row['estado']}</td>
</tr>";
}
?>
</table>
</div>

<?php include 'footer.php'; ?>
