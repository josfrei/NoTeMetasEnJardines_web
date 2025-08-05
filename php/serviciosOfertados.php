<?php
//echo "hola";
include("conecta.php");
$sql = "select servicio	, precio , frecuencia , foto from Servicios";
$resultado = $mysqli->query($sql);
$datos = $resultado->fetch_all();
$num_rows = count($datos);
?><table>
<?php
for ($i = 0; $i < $num_rows; $i++) {
    $servicio = $datos[$i][0];
    $precio = $datos[$i][1];
    $frecuencia = $datos[$i][2];
    $foto = $datos[$i][3];
    ?>
    <td class="modelo-container">
            <img src="img/tipos/<?=$foto?>" class="modelo-img">
        <div class="modelo-info">
            <p><b>SERVICIO:</b><br> <?=$servicio?></p>
            <p><b>PRECIO:</b> <br><?=$precio?> €</p>
            <p><b>FRECUENCIA: <br></b><?=$frecuencia?> días</p>
        </div>
        </td>
    <?php
    }
    ?>
    </tr> <!-- Cierre de la fila -->
</table>

