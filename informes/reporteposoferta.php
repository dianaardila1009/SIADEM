<?php
// ==========================================================================
// SIADEM - REPORTE DE OFERTAS Y ESTADOS DE POSTULACIÓN (PDF ESTILIZADO)
// ==========================================================================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require('../librerias/fpdf/fpdf.php'); // Ajusta esta ruta si es necesario
include('../modelo/conexion.php');

// Validar sesión activa del usuario natural/estudiante
if (!isset($_SESSION['idUsuario'])) {
    die(iconv('UTF-8', 'windows-1252', "Acceso denegado. Debe iniciar sesión."));
}

$usuario_id_sesion = $_SESSION['idUsuario'];

// --- CLASE EXTENDIDA DE FPDF PARA CREAR ENCABEZADO Y PIE VISTOSOS ---
class PDF_SIADEM extends FPDF {
    
    // Encabezado de página institucional
    function Header() {
        // Decoración superior: barra azul rey y barra dorada/gris
        $this->SetFillColor(0, 51, 102); // Azul Oscuro
        $this->Rect(0, 0, 280, 8, 'F');
        
        // Espacio para logos (Si tienes las imágenes, puedes descomentar estas líneas)
        // $this->Image('../../assets/img/logoSIADEM.png', 10, 12, 35);
        // $this->Image('../../assets/img/mintrabajo.png', 230, 12, 40);
        
        $this->SetY(12);
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(0, 51, 102);
        $this->Cell(0, 8, 'SIADEM', 0, 1, 'C');
        
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(80, 80, 80);
        $this->Cell(0, 6, iconv('UTF-8', 'windows-1252', 'REPORTE HISTÓRICO DE POSTULACIONES LABORALES'), 0, 1, 'C');
        
        $this->SetFont('Arial', 'I', 9);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 5, iconv('UTF-8', 'windows-1252', 'Boyacá'), 0, 1, 'C');
        
        // Línea divisoria elegante
        $this->Ln(4);
        $this->SetDrawColor(0, 51, 102);
        $this->SetLineWidth(0.6);
        $this->Line(10, $this->GetY(), 270, $this->GetY());
        $this->Ln(6);
    }

    // Pie de página con numeración automática
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(120, 120, 120);
        
        // Línea sutil superior en el pie
        $this->SetDrawColor(200, 200, 200);
        $this->SetLineWidth(0.2);
        $this->Line(10, $this->GetY() - 2, 270, $this->GetY() - 2);
        
        $this->Cell(130, 5, iconv('UTF-8', 'windows-1252', 'SIADEM © 2026 | Reporte Confidencial de Usuario'), 0, 0, 'L');
        $this->Cell(130, 5, iconv('UTF-8', 'windows-1252', 'Página ') . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }
}

// --- PROCESAMIENTO Y CONSULTA DE DATOS ---
// Traemos las ofertas en las que el usuario se ha postulado y cruzamos con PostulacionOferta
$sql = "SELECT o.*, s.NombreSector, p.EstadoPostulacion, p.FechaPostulacion 
        FROM PostulacionOferta p
        INNER JOIN OfertaLaboral o ON p.OfertaLaboral_id = o.idOfertaLaboral
        INNER JOIN SectorEconomico s ON o.SectorEconomico_id = s.idSectorEconomico
        WHERE p.Usuarios_id = '$usuario_id_sesion'
        ORDER BY p.idPostulacionOferta DESC";

$resultado = mysqli_query($conexionbd, $sql);

// --- CONFIGURACIÓN E INICIALIZACIÓN DEL DOCUMENTO ---
$pdf = new PDF_SIADEM('L', 'mm', 'Letter'); // Horizontal
$pdf->AliasNbPages(); // Para el conteo total de páginas {nb}
$pdf->SetMargins(10, 10, 10);
$pdf->AddPage();

// Información meta del reporte
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(130, 6, iconv('UTF-8', 'windows-1252', 'Fecha de Emisión: ') . date('d/m/Y - h:i A'), 0, 0, 'L');
$pdf->Cell(130, 6, iconv('UTF-8', 'windows-1252', 'ID de Usuario Natural: #') . $usuario_id_sesion, 0, 1, 'R');
$pdf->Ln(4);

// --- ENCABEZADOS DE LA TABLA (ANCHO TOTAL = 260mm) ---
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(255, 255, 255); // Texto Blanco
$pdf->SetFillColor(0, 51, 102);    // Fondo Azul SIADEM
$pdf->SetDrawColor(40, 40, 40);

// Definición exacta de anchos: 40 + 40 + 40 + 35 + 35 + 40 + 30 = 260mm
$pdf->Cell(40, 9, 'Empresa', 1, 0, 'C', true);
$pdf->Cell(40, 9, iconv('UTF-8', 'windows-1252', 'Sector Económico'), 1, 0, 'C', true);
$pdf->Cell(40, 9, 'Cargo Vacante', 1, 0, 'C', true);
$pdf->Cell(35, 9, 'Contrato', 1, 0, 'C', true);
$pdf->Cell(35, 9, 'Experiencia Min.', 1, 0, 'C', true);
$pdf->Cell(40, 9, 'Contacto Empresa', 1, 0, 'C', true);
$pdf->Cell(30, 9, iconv('UTF-8', 'windows-1252', 'Estado Postulación'), 1, 1, 'C', true);

// --- IMPRESIÓN DE FILAS DINÁMICAS ---
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(30, 30, 30);

$es_fila_par = false; // Variable de control para las filas cebradas

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        
        // Alternar el fondo de las filas para mejorar legibilidad
        if ($es_fila_par) {
            $pdf->SetFillColor(245, 245, 245); // Gris claro
        } else {
            $pdf->SetFillColor(255, 255, 255); // Blanco puro
        }
        
        // Guardamos la posición actual antes de renderizar la fila por si hay textos muy largos
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        
        // Establecer una altura base cómoda para la fila
        $altura_celda = 8;
        
        // Dibujamos las celdas estándar de la fila con su respectivo formateo de caracteres
        $pdf->Cell(40, $altura_celda, iconv('UTF-8', 'windows-1252', $fila['NombreEmpresa']), 1, 0, 'L', true);
        $pdf->Cell(40, $altura_celda, iconv('UTF-8', 'windows-1252', $fila['NombreSector']), 1, 0, 'L', true);
        $pdf->Cell(40, $altura_celda, iconv('UTF-8', 'windows-1252', $fila['Cargo']), 1, 0, 'L', true);
        $pdf->Cell(35, $altura_celda, iconv('UTF-8', 'windows-1252', $fila['TipoContrato']), 1, 0, 'C', true);
        $pdf->Cell(35, $altura_celda, iconv('UTF-8', 'windows-1252', $fila['ExperienciaMinima']), 1, 0, 'C', true);
        $pdf->Cell(40, $altura_celda, iconv('UTF-8', 'windows-1252', $fila['CorreoContacto']), 1, 0, 'L', true);
        
        // --- ESTILIZAR EL ESTADO (Colores de alerta para el texto del estado) ---
        $estado = $fila['EstadoPostulacion'];
        if ($estado == 'Pendiente') {
            $pdf->SetTextColor(180, 120, 0); // Texto ocre / amarillo oscuro legible
            $pdf->SetFont('Arial', 'B', 9);
        } else if ($estado == 'Aceptado' || $estado == 'Seleccionado') {
            $pdf->SetTextColor(0, 128, 55); // Verde esmeralda
            $pdf->SetFont('Arial', 'B', 9);
        } else {
            $pdf->SetTextColor(30, 30, 30); // Color por defecto
            $pdf->SetFont('Arial', '', 9);
        }
        
        // Renderizar la celda final del estado y ejecutar el salto de línea
        $pdf->Cell(30, $altura_celda, iconv('UTF-8', 'windows-1252', $estado), 1, 1, 'C', true);
        
        // Restaurar color de texto por defecto para la siguiente vuelta
        $pdf->SetTextColor(30, 30, 30);
        $pdf->SetFont('Arial', '', 9);
        
        // Invertir el interruptor de fila par
        $es_fila_par = !$es_fila_par;
    }
} else {
    // Cuadro informativo estilizado si no hay datos
    $pdf->SetFillColor(255, 243, 205); // Fondo amarillo claro de alerta
    $pdf->SetTextColor(133, 100, 4);     // Texto marrón descriptivo
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(260, 12, iconv('UTF-8', 'windows-1252', 'Usted no se ha postulado a ninguna oferta laboral todavía.'), 1, 1, 'C', true);
}

// Limpiar flujos de salida y renderizar el PDF
ob_clean();
$pdf->Output('I', 'SIADEM_Mis_Postulaciones.pdf');
?>