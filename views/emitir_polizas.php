<?php include 'header.php'; ?>
<div class="container">
<a class="btn" href="dashboard.php">Volver Panel Principal</a>
<a class="btn" href="polizas_listado.php">Ir a Polizas Emitidas</a>
</div>

<div class="container">
<h2>Emitir Póliza</h2>

<form action="../api/polizas/emitir.php" method="POST">


<label>ID Cliente</label>
<input type="number" name="id_cliente" required>

<label>Tipo</label>
<select name="tipo">
<option>Auto</option>
<option>Hogar</option>
<option>Vida</option>
</select>

<label>Cobertura</label>
<input type="text" name="cobertura">

<button class="btn">Emitir</button>

</form>

</div>

<?php include 'footer.php'; ?>
