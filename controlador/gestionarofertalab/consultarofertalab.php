<?php
session_start();
include("../../Modelo/conexion.php");

// Capturar los parámetros de búsqueda y filtrado (Vía GET)
$filtrarSector     = isset($_GET['filter_sector']) ? $_GET['filter_sector'] : '';
$buscarCargo       = isset($_GET['search_cargo']) ? mysqli_real_escape_string($conexionbd, $_GET['search_cargo']) : '';
$filtrarContrato   = isset($_GET['filter_contrato']) ? mysqli_real_escape_string($conexionbd, $_GET['filter_contrato']) : '';
$filtrarExperiencia = isset($_GET['filter_experiencia']) ? mysqli_real_escape_string($conexionbd, $_GET['filter_experiencia']) : '';

// Construir la consulta SQL dinámica basada en lo que use el usuario natural
$sql = "SELECT o.*, s.NombreSector 
        FROM OfertaLaboral o 
        INNER JOIN SectorEconomico s ON o.SectorEconomico_id = s.idSectorEconomico
        WHERE o.Estado = 'Abierta'";

// Si se seleccionó un Sector Económico específico
if (!empty($filtrarSector)) {
    $sql .= " AND o.SectorEconomico_id = '$filtrarSector'";
}

// Si se escribió un Cargo o Empresa a buscar
if (!empty($buscarCargo)) {
    $sql .= " AND (o.Cargo LIKE '%$buscarCargo%' OR o.NombreEmpresa LIKE '%$buscarCargo%')";
}

// Si se seleccionó un Tipo de Contrato
if (!empty($filtrarContrato)) {
    $sql .= " AND o.TipoContrato = '$filtrarContrato'";
}

// Si se seleccionó una Experiencia Mínima
if (!empty($filtrarExperiencia)) {
    $sql .= " AND o.ExperienciaMinima = '$filtrarExperiencia'";
}

// Ordenar por las ofertas más recientes primero
$sql .= " ORDER BY o.idOfertaLaboral DESC";
$resultado = mysqli_query($conexionbd, $sql);
?>