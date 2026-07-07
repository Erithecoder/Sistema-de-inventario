<?php
include 'conexion.php';

// Requerimos la librería FPDF que acabas de descargar
require('fpdf.php');

// Validación: Cualquiera que haya iniciado sesión (Admin o Vendedor) puede imprimir
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// EFICACIA: Extendemos la clase FPDF para personalizar la plantilla
class PDF extends FPDF {
    // Cabecera de página
    function Header() {
        // Configuramos la fuente (Arial, Negrita, tamaño 15)
        $this->SetFont('Arial', 'B', 15);
        
        // Título centrado
        $this->Cell(0, 10, utf8_decode('La Sombrilla de Totoro'), 0, 1, 'C');
        
        // Subtítulo
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 10, utf8_decode('Reporte General de Inventario'), 0, 1, 'C');
        
        // Salto de línea para separar el título de la tabla
        $this->Ln(10);
    }

    // Pie de página
    function Footer() {
        // Posición a 1,5 cm del final
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        // Número de página dinámico
        $this->Cell(0, 10, utf8_decode('Página ').$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}

// OBTENER LOS DATOS
try {
    $stmt = $conexion->query("SELECT * FROM productos");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar los datos: " . $e->getMessage());
}

// INICIALIZAR EL PDF
$pdf = new PDF();
// AliasNbPages es necesario para que funcione el total de páginas en el Footer {nb}
$pdf->AliasNbPages(); 
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 10);

// DISEÑO DE LA TABLA: Colores para la cabecera (Verde Bootstrap)
$pdf->SetFillColor(25, 135, 84); 
$pdf->SetTextColor(255); // Texto blanco
$pdf->SetDrawColor(20, 108, 67); // Borde verde oscuro

// Anchos de las columnas (Deben sumar aprox 190 para ocupar todo el ancho A4)
$w = array(15, 65, 65, 20, 25);

// Imprimir Cabeceras
$pdf->Cell($w[0], 10, 'ID', 1, 0, 'C', true);
$pdf->Cell($w[1], 10, 'Nombre', 1, 0, 'C', true);
$pdf->Cell($w[2], 10, utf8_decode('Descripción'), 1, 0, 'C', true);
$pdf->Cell($w[3], 10, 'Cant.', 1, 0, 'C', true);
$pdf->Cell($w[4], 10, 'Precio ($)', 1, 0, 'C', true);
$pdf->Ln();

// Restaurar colores para los datos normales
$pdf->SetFillColor(244, 246, 249); // Fondo gris muy claro para filas intercaladas
$pdf->SetTextColor(0); // Texto negro
$pdf->SetFont('Arial', '', 10);

$fill = false; // Variable para alternar el fondo de las filas

// RECORRER PRODUCTOS E IMPRIMIR FILAS
foreach ($productos as $row) {
    $pdf->Cell($w[0], 8, $row['id_producto'], 1, 0, 'C', $fill);
    
    // SIMPLICIDAD: Si el texto es muy largo, lo cortamos con substr() para no descuadrar la tabla
    $nombre = strlen($row['nombre']) > 32 ? substr($row['nombre'], 0, 29) . '...' : $row['nombre'];
    $pdf->Cell($w[1], 8, utf8_decode($nombre), 1, 0, 'L', $fill);
    
    $desc = strlen($row['descripcion']) > 32 ? substr($row['descripcion'], 0, 29) . '...' : $row['descripcion'];
    $pdf->Cell($w[2], 8, utf8_decode($desc), 1, 0, 'L', $fill);
    
    $pdf->Cell($w[3], 8, $row['cantidad'], 1, 0, 'C', $fill);
    $pdf->Cell($w[4], 8, number_format($row['precio'], 2), 1, 0, 'R', $fill);
    
    $pdf->Ln();
    $fill = !$fill; // Cambiamos el estado para que la siguiente fila tenga otro color
}

// GENERAR EL PDF
// El parámetro 'I' (Inline) le dice al navegador que muestre el PDF en una nueva pestaña
$pdf->Output('I', 'Inventario_Totoro.pdf');
?>