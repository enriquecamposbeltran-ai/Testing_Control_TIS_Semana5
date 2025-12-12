<?php include 'header.php'; ?>
<div class="container">
<a class="btn" href="dashboard.php">Volver Panel Principal</a>
<a class="btn" href="clientes_listado.php">Ir a Listado Clientes</a>
</div>
<div class="container">
<h2>Registrar Cliente</h2>

<form action="../api/clientes/crear.php" method="POST">

<label>Nombre</label>
<input type="text" name="nombre" required>

<label>RUT</label>
<input type="text" name="rut" required>

<label>Dirección</label>
<input type="text" name="direccion">

<label>Teléfono</label>
<input type="text" name="telefono">

<button class="btn">Registrar</button>
</form>

</div>

<?php include 'footer.php'; ?>
