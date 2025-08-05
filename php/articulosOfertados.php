<?php
//echo "hola";
include("conecta.php");
$sql = "select articulo, descripcion, precio, stock, foto from Articulos";
$resultado = $mysqli->query($sql);
$datos = $resultado->fetch_all();
$num_rows = count($datos);
?>
<table>
    <tr> <!-- Nueva fila -->
        <?php
        for ($i = 0; $i < $num_rows; $i++) {
            $articulo = $datos[$i][0];
            $descripcion = $datos[$i][1];
            $precio = $datos[$i][2];
            $stock = $datos[$i][3];
            $foto = $datos[$i][4];
        ?>
            <td class="modelo-container">
                    <img src="img/tipos/<?= $foto ?>" class="modelo-img">
                    <div class="modelo-info">
                        <p><b>ARTÍCULO:</b> <br><?= $articulo ?></p>
                        <p><b>DESCRIPCIÓN:</b> <br><?= $descripcion ?></p>
                        <p><b>PRECIO: </b><br><?= $precio ?></p>
                        <p><b>Stock:</b> <br><?= $stock ?> unidades</p><br>
                    </div>
            </td>
        <?php
        }
        ?>
    </tr> <!-- Cierre de la fila -->
</table>