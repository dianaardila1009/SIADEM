<?php
// 1. Inicializar la sesión y cargar las librerías requeridas
session_start();
require('../librerias/fpdf/fpdf.php'); // Ajusta esta ruta según tu estructura de carpetas
include('../modelo/conexion.php');

// Control de seguridad: Validar que la empresa tenga sesión activa
if (!isset($_SESSION['idUsuario'])) {
    echo "Acceso denegado. Debe iniciar sesión.";
    exit();
}

$idEmpresaSesion = $_SESSION['idUsuario'];

/* Crear una instancia de FPDF */
$pdf = new FPDF('L', 'mm', 'Letter'); // Usamos 'L' (Landscape / Horizontal) para que quepan bien todas las columnas

$pdf->AddPage();

// --- ENCABEZADO DEL REPORTE ---
$pdf->SetFont('Arial', 'B', 16);
// Título centralizado
$pdf->Cell(0, 10, 'SIADEM - REPORTE DE OFERTAS LABORALES', 0, 1, 'C');

$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 5, iconv('UTF-8', 'windows-1252', 'Plataforma Estratégica de Vinculación Laboral y Productiva'), 0, 1, 'C');
$pdf->Cell(0, 5, 'Fecha de Generacion: ' . date('d/m/Y'), 0, 1, 'C');

$pdf->Ln(10); // Espacio de separación

// --- ENCABEZADOS DE LA TABLA (ANCHO TOTAL = 260mm aprox) ---
$pdf->SetFont('Arial', 'B', 9);

// Definimos los anchos de cada columna para tener control total
// 45 + 40 + 40 + 30 + 35 + 45 + 25 = 260mm
$pdf->Cell(45, 8, 'Empresa', 1, 0, 'C');
$pdf->Cell(40, 8, iconv('UTF-8', 'windows-1252', 'Sector Económico'), 1, 0, 'C');
$pdf->Cell(40, 8, 'Cargo a Ocupar', 1, 0, 'C');
$pdf->Cell(30, 8, 'Contrato', 1, 0, 'C');
$pdf->Cell(35, 8, 'Experiencia', 1, 0, 'C');
$pdf->Cell(45, 8, 'Correo Contacto', 1, 0, 'C');
$pdf->Cell(25, 8, 'Estado', 1, 1, 'C'); // El último parámetro '1' crea el salto de línea

// --- CONSULTA DE DATOS FILTRADOS POR LA SESIÓN ---
$sql = "SELECT o.*, s.NombreSector 
        FROM OfertaLaboral o 
        INNER JOIN SectorEconomico s ON o.SectorEconomico_id = s.idSectorEconomico
        WHERE o.Usuarios_id = '$idEmpresaSesion'
        ORDER BY o.idOfertaLaboral ASC";

$resultado = mysqli_query($conexionbd, $sql);

// --- RENDERIZADO DE LAS FILAS ---
$pdf->SetFont('Arial', '', 9);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while($fila = mysqli_fetch_assoc($resultado)){
        
        // Usamos iconv para evitar problemas con tildes o caracteres especiales (como la 'ñ')
        $pdf->Cell(45, 8, iconv('UTF-8', 'windows-1252', $fila['NombreEmpresa']), 1, 0, 'L');
        $pdf->Cell(40, 8, iconv('UTF-8', 'windows-1252', $fila['NombreSector']), 1, 0, 'L');
        $pdf->Cell(40, 8, iconv('UTF-8', 'windows-1252', $fila['Cargo']), 1, 0, 'L');
        $pdf->Cell(30, 8, iconv('UTF-8', 'windows-1252', $fila['TipoContrato']), 1, 0, 'C');
        $pdf->Cell(35, 8, iconv('UTF-8', 'windows-1252', $fila['ExperienciaMinima']), 1, 0, 'C');
        $pdf->Cell(45, 8, iconv('UTF-8', 'windows-1252', $fila['CorreoContacto']), 1, 0, 'L');
        $pdf->Cell(25, 8, iconv('UTF-8', 'windows-1252', $fila['Estado']), 1, 1, 'C'); // Salto de línea al final de la fila
    }
} else {
    // Mensaje en caso de que la empresa no tenga ofertas aún
    $pdf->Cell(260, 10, iconv('UTF-8', 'windows-1252', 'No tiene ofertas laborales registradas actualmente.'), 1, 1, 'C');
}

// Cierre y renderizado del PDF en el navegador
$pdf->Output();
?>