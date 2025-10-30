<?php
include("conexion.php");
if(isset($_GET['id'])){
    $id = $_GET['id'];
    //Datos del usuario
    $sql = "SELECT * FROM usuarios WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();

    if(!$usuario){
        echo "Usuario no encontrado";
        exit;
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    $sql = "UPDATE usuarios SET nombre=?, correo=? WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssi", $nombre, $correo, $id);

    if($stmt->execute()){
        header("Location: privado.php");
    } else {
        echo "Error al actualizar";
    }
}
?>
<link rel="stylesheet" href="estilo.css">
<form method="POST">
    <h2>Editar Usuario</h2>
    <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required><br>
    <input type="email" name="correo" value="<?php echo $usuario['correo']; ?>" required><br>
    <button type="submit" class="boton-editar">Guardar</button>
</form>