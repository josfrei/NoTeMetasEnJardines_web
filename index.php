<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <script type="text/javascript" src="js/cafeteria.js"></script>

    <title>Vivero No te metas en jardines</title>
</head>

<body onload="carga('somos')">
<nav>
    <div id="encabezado">
    <img src="img/logoJardineria.png" id="logoImgIndex">
    </div>
    <div id="superior" class="sup">
        <div class="button-group">
        <button id="somos" class="inicio" onclick="carga('somos')">QUIENES SOMOS</button>
                <button id="articulos" class="inicio" onclick="carga('articulos')">ARTÍCULOS</button>
                <button id="plantas" class="inicio" onclick="carga('plantas')">PLANTAS</button>
                <button id="servicios" class="inicio" onclick="carga('servicios')">SERVICIOS</button>
                <button id="rangos" class="inicio" onclick="carga('rangos')">RANGOS IDEALES</button>
                <button id="ejemplos" class="inicio" onclick="carga('ejemplos')">EJEMPLOS</button>
                <button id="perfil" class="inicio" onclick="carga('perfil')">TU CUENTA</button>
            <button id="categorias" class="inicio" onclick="carga('categorias')">COMPRAR </button>
        </div>
    </div>
    <div id="cuerpo" class="inferior"></div>
    <div id="ticket" class="derecha"></div>
    <div id="factura" class="dInf"></div>
    </nav>

</body>

</html>