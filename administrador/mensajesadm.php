<?php
include("../conexion/conexion.php");

$sql = "SELECT * FROM vm_mensajes ORDER BY fecha DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
   <meta charset="UTF-8">
   <title>Mensajes Recibidos</title>
   <style>
      body {
         font-family: Arial, sans-serif;
         background: #f4f4f4;
         padding: 20px;
      }
      h2 {
         text-align: center;
         color: #333;
      }
      table {
         width: 90%;
         margin: auto;
         border-collapse: collapse;
         background: #fff;
         box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
      }
      th, td {
         padding: 12px;
         border: 1px solid #ddd;
         text-align: left;
      }
      th {
         background: #ff2929;
         color: #fff;
      }
      tr:nth-child(even) {
         background: #f9f9f9;
      }
   </style>
</head>
<body>
   <h2> Mensajes Recibidos</h2>
   <table>
      <tr>
         <th>ID</th>
         <th>Nombre</th>
         <th>Correo</th>
         <th>Mensaje</th>
         <th>Fecha</th>
      </tr>
      <?php
      if (mysqli_num_rows($result) > 0) {
         while ($row = mysqli_fetch_assoc($result)) {
            echo 
            "<tr>
               <td>".$row['id']."</td>
               <td>".htmlspecialchars($row['nombre'])."</td>
               <td>".htmlspecialchars($row['correo'])."</td>
               <td>".htmlspecialchars($row['mensaje'])."</td>
               <td>".$row['fecha']."</td>
            </tr>";
         }
      } else {
         echo "<tr><td colspan='5'>No hay mensajes registrados</td></tr>";
      }
      ?>
   </table>
</body>
</html>
</html>