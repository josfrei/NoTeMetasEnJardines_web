<?php
//echo "hola";
include("conecta.php");
$sql = "select planta, descripcion, precio, humedadAmbiental, temperatura, humedadTierra, nivelAgua, foto from Plantas";
$resultado = $mysqli->query($sql);
$datos = $resultado->fetch_all();
$num_rows = count($datos);
?>
<table>
    <tr> <!-- Nueva fila -->
        <?php
        for ($i = 0; $i < $num_rows; $i++) {
            $planta = $datos[$i][0];
            $descripcion = $datos[$i][1];
            $precio = $datos[$i][2];
            $humedadAmbiental = $datos[$i][3];
            $temperatura = $datos[$i][4];
            $humedadTierra = $datos[$i][5];
            $nivelAgua = $datos[$i][6];
            $foto = $datos[$i][7];
        ?>
            <td class="modelo-container">
                <img src="img/tipos/<?= $foto ?>" class="modelo-img">
                <div class="modelo-info">
                    <p><b>PLANTA:</b> <br><?= $planta ?></p>
                    <p><b>DESCRIPCIÓN:</b><br> <?= $descripcion ?></p>
                    <p><b>PRECIO: </b><br><?= $precio ?> €</p>
                    <p><b>HUMEDAD AMBIENTAL:</b><br> <?= $humedadAmbiental ?>%</p>
                    <p><b>TEMPERATURA:</b> <br><?= $temperatura ?> ºC</p>
                    <p><b>HUMEDAD TIERRA:</b> <br><?= $humedadTierra ?>%</p>
                    <p><b>NIVEL AGUA:</b><br> <?= $nivelAgua ?>%</p>
                </div>
            </td>
        <?php
        }
        ?>
    </tr> <!-- Cierre de la fila -->
</table>