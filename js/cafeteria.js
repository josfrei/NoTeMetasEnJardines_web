var cantidad = 0;
var importe = 0;

function carga(tipo) {


    switch (tipo) {
        case 'somos':
            $('#ticketForm').empty();
            $('#factura').empty();
            importe = 0;
            $('#cuerpo').load('php/quienesSomos.php');
            break;
        case 'articulos':
            $('#ticketForm').empty();
            $('#factura').empty();
            importe = 0;
            $('#cuerpo').load('php/articulosOfertados.php');
            break;
        case 'plantas':
            $('#ticketForm').empty();
            $('#factura').empty();
            importe = 0;
            $('#cuerpo').load('php/plantas.php');
            break;
        case 'servicios':
            $('#ticketForm').empty();
            $('#factura').empty();
            importe = 0;
            $('#cuerpo').load('php/serviciosOfertados.php');
            break;
        case 'rangos':
            $('#ticketForm').empty();
            $('#factura').empty();
            importe = 0;
            $('#cuerpo').load('php/rangos.php');
            break;
        case 'ejemplos':
            $('#ticketForm').empty();
            $('#factura').empty();
            importe = 0;
            $('#cuerpo').load('php/ejemplos.php');
            break;
        case 'perfil':
            $('#ticketForm').empty();
            $('#factura').empty();
            importe = 0;
            window.location.href = "****************:5173/";
            break;
        case 'categorias':
            //alert("Has escogido categorías");
            $('#cuerpo').load('php/categorias.php');
            break;
    }
}


function muestraPro(categoriaEscogida) {
    $('#cuerpo').load('php/productos.php', { cate: categoriaEscogida });
}
function muestraArt(categoriaEscogida) {
    $('#cuerpo').load('php/articulos.php', { cate: categoriaEscogida });
}
function muestraServ(categoriaEscogida) {
    $('#cuerpo').load('php/servicios.php', { cate: categoriaEscogida });
}

function pro(producto, precio) {
    var prod = producto.replace(/\s/g, "_");
    /*Reemplaza CAFE CON LECHE por CAFE_CON_LECHE */
    //alert(producto+".........."+precio+"______"+prod);
    cantidad = $("#Cant_" + prod).val();
    if ($('#ticketForm').length == 0) {
        $('#ticket').append("<form id='ticketForm' name='ticketForm' method='post' action='php/factura.php'>");
    }

    if (cantidad == null) {
        $('#ticketForm').append("<div id='Div_" + prod + "'>");
        $('#Div_' + prod).append("<input type='text' name='" + prod + "' id='" + prod + "' value='" + producto + "' readonly />");
        $('#Div_' + prod).append("<input type='text' name='pre_" + prod + "' id='pre_" + prod + "' value='" + precio + "' class='peke'  readonly />");
        $('#Div_' + prod).append("<input type='number' name='Cant_" + prod + "' id='Cant_" + prod + "' value='1' class='peke' readonly/>");
        $('#Div_' + prod).append("<button type='button' id='M_" + prod + "' onclick='resta(\"" + prod + "\")' class='peke'>-</button>");
        $('#Div_' + prod).append("<button type='button' id='B_" + prod + "' onclick='eliminar(\"" + prod + "\")' class='peke'>x</button>");
    }//llave del if
    else {
        cantidad++;
        $('#Cant_' + prod).val(cantidad);
    }
    let prize = $('#pre_' + prod).val();
    prize = parseFloat(prize);
    totalizar(prize, 1);
}

function resta(prod) {
    cantidad = $("#Cant_" + prod).val();
    cantidad--;

    if (cantidad > 0) {
        let prize = $('#pre_' + prod).val();
        prize = parseFloat(prize);
        totalizar(prize, -1);
        $('#Cant_' + prod).val(cantidad);
    } else {
        eliminar(prod);
    }

}

function eliminar(prod) {
    let prize = $('#pre_' + prod).val();
    prize = parseFloat(prize);
    cantidad = $('#Cant_' + prod).val();
    cantidad = (-1) * parseFloat(cantidad);
    totalizar(prize, cantidad);
    $('#Div_' + prod).remove();
}
function totalizar(pre, cant) {
    importe += parseFloat(pre) * parseFloat(cant);
    $('#enviarFact').remove();

    if ($('#importe').val() == null) {
        $('#factura').append("<input type='text' name='importe' id='importe' value='" + importe.toFixed(2) + "' readonly />");
    } else {
        $('#importe').val(importe.toFixed(2));
    }

    $('#ticketForm').append("<button type='submit' name='enviarFact' id='enviarFact'>Facturar</button>");

    if ($('#importe').val() == 0.0) {
        $('#importe').remove();
        $('#enviarFact').remove();
    }
}

function recargarPagina(paginaDestino, tiempo) {
    setTimeout(function () {
        window.location.href = paginaDestino; // Cambia 'otra_pagina.php' por la URL de la página a la que quieres redirigir
    }, tiempo);
}

function comprDni(){
    var dni=document.getElementById("introDni").value;
    var letras=["T","R","W","A","G","M","Y","F","P","D","X"
    ,"B","N","J","Z","S","Q","V","H","L","C","K","E"];
    // Se queda con la posición 8 empezando desde 0
    var letraDNI=dni.substr(8);
    //cadena.substr(posición en la que empieza, longitud a coger);
    let numDNI=dni.substr(0,8);
    let resto = numDNI % 23;
    if(letraDNI == letras[resto]){
        document.getElementById("mensaje").innerHTML="El DNI es correcto";
        document.getElementById("enviar").disabled=false;
    }
    else{
        document.getElementById("mensaje").innerHTML="El DNI es incorrecto";
    }
}
