<?php
session_start();
include("conexion.php");
if (!isset($_SESSION["usuario_id"])) {
    header("Location: iniciar_sesion.php");
    exit;
}
//Usuarios
$sql = "SELECT * FROM usuarios";
$resultado = $conexion->query($sql);
?>
<link rel="stylesheet" href="estilo.css">
<h2>Bienvenido, <?php echo $_SESSION["usuario_nombre"]; ?>!</h2>
<a href="salir.php">Cerrar sesión</a>
<h3>Lista de usuarios:</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Acciones</th>
    </tr>
    <?php while($usuario = $resultado->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $usuario['id']; ?></td>
        <td><?php echo $usuario['nombre']; ?></td>
        <td><?php echo $usuario['correo']; ?></td>
        <td>
            <a href="editar.php?id=<?php echo $usuario['id']; ?>">Editar</a> | 
            <a href="eliminar.php?id=<?php echo $usuario['id']; ?>" class="boton-eliminar" onclick="return confirm('¿Seguro que quieres eliminar?');">Eliminar</a>
        </td>
    </tr>
    <?php } ?>
</table>