<?php include 'header.php'; ?>

<div class="container">
<a class="btn" href="dashboard.php">Volver Panel Principal</a>
<a class="btn" href="pagos_listado.php">Ir a Listado Pagos</a>
</div>

<div class="container">
<h2>Registrar Pago</h2>

<form action="../api/pagos/registrar.php" method="POST">

<label>ID Póliza</label>
<input type="number" name="id_poliza" required>

<label>Monto</label>
<input type="number" name="monto" required>

<label>Método</label>
<select name="metodo">
<option>Efectivo</option>
<option>Tarjeta</option>
<option>Transferencia</option>
<option>Vale Vista</option>
</select>

<button class="btn">Registrar Pago</button>

</form>
</div>

<?php include 'footer.php'; ?>
