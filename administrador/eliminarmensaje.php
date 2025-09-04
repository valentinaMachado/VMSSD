
<?php
include("../conexion/conexion.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM vm_mensajes WHERE id=$id");
}

header("Location: mensajesadm.php");
exit;
?>