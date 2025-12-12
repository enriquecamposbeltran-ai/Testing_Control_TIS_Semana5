<?php include 'header.php'; ?>

<div class="container">
<h2>Acceso al Sistema</h2>

<form action="../api/usuarios/login.php" method="POST">
<label>Usuario</label>
<input type="text" name="usuario" required>

<label>Contraseña</label>
<input type="password" name="password" required>

<button class="btn">Ingresar</button>
</form>

</div>

<?php include 'footer.php'; ?>
