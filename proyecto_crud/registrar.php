<?php
require_once "conexion.php"; // conexión a la DB

$mensaje = ""; // variable para mensajes

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $contrasena = $_POST["contrasena"];

    if ($nombre === "" || $correo === "" || $contrasena === "") {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        // Validar si el correo ya existe
        $sql = "SELECT id FROM usuarios WHERE correo = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows > 0) {
            $mensaje = "El correo ya está registrado.";
        } else {
            // Insertar usuario
            $sql = "INSERT INTO usuarios (nombre, correo, contrasena_hash) VALUES (?, ?, ?)";
            $stmt_insert = $conexion->prepare($sql);
            $pass_hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $stmt_insert->bind_param("sss", $nombre, $correo, $pass_hash);            
if ($stmt_insert->execute()) {
    $mensaje = "Registro exitoso.";
} else {
    $mensaje = "Error al registrar: " . $conexion->error;
}
$stmt_insert->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar usuario</title>
  <link rel="stylesheet" href="estilo.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
  <div class="contenedor">
    <div class="tarjeta">
      <div class="encabezado">
        <h1>Registrar usuario</h1>
      </div>
      <p class="sub">Crea una cuenta para acceder a la zona privada.</p>

      <!-- Mensajes -->
      <?php if ($mensaje !== ""): ?>
        <p class="mensaje <?= strpos($mensaje, 'exitoso') !== false ? 'mensaje--ok' : 'mensaje--error' ?>">
          <?= htmlspecialchars($mensaje) ?>
        </p>
      <?php endif; ?>

      <!-- Formulario de registro -->
      <form method="post" action="" novalidate>
        <div class="campo">
          <label for="nombre">Nombre</label>
          <input id="nombre" name="nombre" type="text" required maxlength="100" autocomplete="name">
        </div>

        <div class="campo">
          <label for="correo">Correo</label>
          <input id="correo" name="correo" type="email" required maxlength="120" autocomplete="email">
        </div>

        <div class="campo">
          <label for="contrasena">Contraseña</label>
          <input id="contrasena" name="contrasena" type="password" required minlength="6" autocomplete="new-password">
        </div>

        <div class="barra-acciones">
          <button class="boton" type="submit">Crear cuenta</button>
          <a class="boton boton-sec" href="iniciar_sesion.php">Ir a iniciar sesión</a>
        </div>
      </form>

      <hr class="hr">

      <!-- Navegación -->
      <p class="nav">
        <a href="registrar.php">Registrar</a>
        <a href="iniciar_sesion.php">Iniciar sesión</a>
        <a href="privado.php">Privado</a>
        <a href="salir.php">Salir</a>
      </p>
    </div>
  </div>
</body>
</html>