<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/styleFactura.css">
    <script type="text/javascript" src="../js/cafeteria.js"></script>

    <title>Cafetería</title>
</head>

<body>
    <a href="../index.php" style="text-decoration: none;">
        <button style="padding: 10px 20px; font-size: 16px;">Volver a Index</button>
    </a>
    <div>
        <img id="logoImg" src="../img/logoJardineria.png" />
        <label>C/ Ramón Cabanillas</label>
        <label>A Coruña</label>
        <label>981 123 456</label>
    </div>
    <form action="crear.php" method="post">

        <table>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Importe</th>
            </tr>
            <?php
            $i = 0;
            $total = 0;
            $cont = 0;

            foreach ($_POST as $value) {
                if ($value != null) {
                    if ($i % 3 == 0) {
                        $producto[$cont] = $value;
                        $prod = str_replace(" ", "_", $producto[$cont]);
                        echo "<tr><td><input type='text' name='Pro_$prod' value='{$producto[$cont]}' readonly /></td>";
                    }
                    if ($i % 3 == 1) {
                        $precio[$cont] = $value;
                        echo "<td><input type='text' name='Precio_$prod' value='{$precio[$cont]}' readonly /></td>";
                    }
                    if ($i % 3 == 2) {
                        $cantidad[$cont] = $value;
                        $importe[$cont] = $precio[$cont] * $cantidad[$cont];
                        $total += $importe[$cont];
                        echo "<td><input type='text' name='Cantidad_$prod' value='{$cantidad[$cont]}' readonly /></td>";
                        echo "<td><input type='text' name='Importe_$prod' value='{$importe[$cont]}' readonly /></td></tr>";
                        $cont++;
                    }
                    $i++;
                }
            }
            ?>
        </table>

        <?php
        include("conecta.php");
        $fecha = date("Y-m-d");
        $pago = "CONTADO";
        $cliente = "CONTADO";
        $baseSF = $total / 1.10;
        $ivaSF = $total - $baseSF;

        $base = number_format($baseSF, 2, '.', '');
        $iva = number_format($ivaSF, 2, '.', '');

        $sql = "INSERT INTO 2024_25_factucafeteria VALUES (null, '$fecha',  '$base', '$iva', '$total', '$cliente','$pago')";
        $mysqli->query($sql);

        $sql = "SELECT nFact FROM 2024_25_factucafeteria";
        $resultado = $mysqli->query($sql);
        $datos = $resultado->fetch_all();
        $indice = count($datos) - 1;
        $numeroFact = $indice <= 0 ? 1 : $datos[$indice][0];

        for ($i = 0; $i < count($producto); $i++) {
            $sql = "INSERT INTO 2024_25_lincafeteria VALUES (null, '$numeroFact', '$producto[$i]', '$cantidad[$i]', '$precio[$i]')";
            $mysqli->query($sql);
        }
        ?>

        Introduce tus datos
        <input type="text" name="nombreCliente" id="nombreCliente" placeholder="Nombre" required>
        <input type="text" name="apellidosCliente" id="apellidosCliente" placeholder="Apellidos" required>
        <input type="text" name="dniCliente" id="dniCliente" placeholder="Dni" required>
        <input type="text" name="telefonoCliente" id="telefonoCliente" placeholder="Telefono" required>
        <input type="text" name="emailCliente" id="emailCliente" placeholder="Email" required>
        <br>
        <input type="text" name="numTarjeta" id="numTarjeta" placeholder="Nº tarjeta" required>
        <input type="text" name="cvv" id="cvv" placeholder="CVV" required>
        <input type="text" name="fechaCaducidad" id="fechaCaducidad" placeholder="Fecha caducidad" required>


        <input type="hidden" name="numeroF" value="<?= $numeroFact ?>" />
        <input type="hidden" name="fechaF" value="<?= $fecha ?>" />
        <input type="hidden" name="pagoF" value="<?= $pago ?>" />
        <input type="hidden" name="baseF" value="<?= $base ?>" />
        <input type="hidden" name="ivaF" value="<?= $iva ?>" />
        <input type="hidden" name="totalF" value="<?= $total ?>" />

        <button type="submit" name="enviar" id="enviar">Enviar</button>
        <button type="reset" name="reset">Borrar</button>

    </form>
</body>

</html>