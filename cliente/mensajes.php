<?php
include("../conexion/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $correo = mysqli_real_escape_string($conn, $_POST['correo']);
    $mensaje = mysqli_real_escape_string($conn, $_POST['mensaje']);

    $sql = "INSERT INTO vm_mensajes (nombre, correo, mensaje, fecha) 
            VALUES ('$nombre', '$correo', '$mensaje', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Mensaje enviado correctamente'); window.location.href='../cliente/indexCli.html#seccioncontacto';</script>";
    } else {
        echo "Error al guardar el mensaje: " . mysqli_error($conn);
    }
}
?>