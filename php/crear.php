<?PHP
//print_r($_POST);
require('../pdf/fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();

$nombre = $_POST["nombreCliente"];
$apellidos = $_POST["apellidosCliente"];
$dni = $_POST["apellidosCliente"];
$telefono = $_POST["telefonoCliente"];
$email = $_POST["emailCliente"];

$pdf->SetFont('Arial', 'B', 18);

$destino = "../img/logoJardineria.png";
$pdf->Image($destino, 160, 10, 30, 30);
$pdf->Cell(50, 8, mb_convert_encoding("Vivero No te metas en jardines", 'ISO-8859-1', 'UTF-8'));

$pdf->Ln();

$pdf->SetFont('Arial', '', 8);

$pdf->Cell(50, 8, mb_convert_encoding("C/ Ramón Cabanillas", 'ISO-8859-1', 'UTF-8'));
$pdf->Ln();

$pdf->Cell(50, 8, mb_convert_encoding("15007 A Coruña", 'ISO-8859-1', 'UTF-8'));
$pdf->Ln();

$pdf->Cell(50, 8, "981 123 456");
$pdf->Ln( 10);
$pdf->Ln( 10);

$pdf->SetFont('Arial', 'B', 12);

$nF = $_POST["numeroF"];
$pdf->Cell(50, 10,  mb_convert_encoding("Núm. fact.: ", 'ISO-8859-1', 'UTF-8').$nF);
$pdf->Ln();

$fF = $_POST["fechaF"];
$pdf->Cell(50, 10,  mb_convert_encoding("Fecha: ", 'ISO-8859-1', 'UTF-8'). $fF);
$pdf->Ln( );

$nombreApellidos = $nombre . " " . $apellidos;
$telefonoEmail = $telefono . " " . $email;
$pdf->Cell(50, 10, $nombreApellidos);
$pdf->Ln( );
$pdf->Cell(50, 10, $telefonoEmail);
$pdf->Ln( );
$pdf->Ln(); 

$pdf->SetFont('Arial', 'BU', 9);

$pdf->Cell(50, 10, "Producto");
$pdf->Cell(50, 10,  mb_convert_encoding("euros/unid.", 'ISO-8859-1', 'UTF-8'));
$pdf->Cell(50, 10, "Cant.");
$pdf->Cell(50, 10, "Total");

$pdf->SetFont('Arial', '', 12);

$values = array_values($_POST); 
for($i=0;$i<count($values)-15;$i++){
    if($i%4==0){
        $pdf->Ln();
    } 
    $pdf->Cell(50,10,$values[$i]);
}  

$pF = $_POST["pagoF"];
$bF = $_POST["baseF"];
$iF = $_POST["ivaF"];
$tF = $_POST["totalF"];

$pdf->Ln(); 
$pdf->Ln( );

$pdf->SetFont('Arial', 'B', 12);

$yPos = $pdf->GetY(); 

$pdf->SetY($yPos);
$pdf->SetX(-70); 
$pdf->Cell(50, 10, mb_convert_encoding("Tipo pago: ", 'ISO-8859-1', 'UTF-8') . $pF, 0, 1, 'R');

$pdf->SetY($yPos + 10); 
$pdf->SetX(-93); 
$pdf->Cell(50, 10, mb_convert_encoding("Base: ", 'ISO-8859-1', 'UTF-8') . $bF, 0, 1, 'R');

$pdf->SetY($yPos + 20);
$pdf->SetX(-96); 
$pdf->Cell(50, 10, mb_convert_encoding("IVA: ", 'ISO-8859-1', 'UTF-8') . $iF, 0, 1, 'R');

$pdf->SetY($yPos + 30);
$pdf->SetX(-70); 
$pdf->Cell(50, 10, mb_convert_encoding("TOTAL: ", 'ISO-8859-1', 'UTF-8') . $tF, 0, 1, 'R');

// Output PDF
//$pdf->Output("../facturas/factura_" . $nF . ".pdf", "F");
$pdf->Output("../facturas/factura_" . $nF . ".pdf", "I");
?>

<script>
    window.location.href = "../index.php"
</script>