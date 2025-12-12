<?php include 'header.php'; ?>

<div class="container">
<a class="btn" href="dashboard.php">Volver Panel Principal</a>
</div>

<div class="container">
<h2>Registrar Siniestro</h2>

<form action="../api/siniestros/registrar.php" method="POST">

<label>ID Póliza</label>
<input type="number" name="id_poliza" required>

<label>Descripción</label>
<textarea name="descripcion"></textarea>

<button class="btn">Registrar</button>

<a class="btn" href="dashboard.php">Regresar Inicio</a>
</form>

</div>

<?php include 'footer.php'; ?>
