<?php
//echo "hola";
include("../cnx/conecta.php");
$sql = "select nivel, humedadAmbiental	, temperatura	, humedadTierra , nivelAgua, plantas,  foto from RangosIdeales";
$resultado = $mysqli->query($sql);
$datos = $resultado->fetch_all();
$num_rows = count($datos);
?><table>
<?php
for ($i = 0; $i < $num_rows; $i++) {
    $nivel = $datos[$i][0];
    $humedadAmbiental = $datos[$i][1];
    $temperatura = $datos[$i][2];
    $humedadTierra = $datos[$i][3];
    $nivelAgua = $datos[$i][4];
    $plantas = $datos[$i][5];
    $foto = $datos[$i][6];
    ?>
    <td class="modelo-container">
            <img src="img/tipos/<?=$foto?>" class="modelo-img">
        <div class="modelo-info">
            <p><b>NIVEL:</b> <?=$nivel?></p>
            <p><b>HUMEDAD AMBIENTAL:</b> <br></BR><?=$humedadAmbiental?>%</p>
            <p><b>TEMPERATURA: </b> <br><?=$temperatura?>ºC</p>
            <p><b>HUMEDAD TIERRA:</b><br> <?=$humedadTierra?>%</p>
            <p><b>NIVEL AGUA:</b> <br><?=$nivelAgua?>%</p>
            <p><b>POR EJEMPLO:</b> <br><?=$plantas?></p>
        </div>
        </td>
    <?php
    }
    ?>
    </tr> <!-- Cierre de la fila -->
</table>

