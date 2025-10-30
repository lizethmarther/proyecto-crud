<?php
include("conexion.php");
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM usuarios WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        header("Location: privado.php");
        exit;
    } else {
        echo "Error al eliminar";
    }
}
?>