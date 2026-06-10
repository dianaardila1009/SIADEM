<?php
session_start(); // Crucial para poder leer el idUsuario que inició sesión
include("../../Modelo/conexion.php");

// CONTROL DE SEGURIDAD: Si no hay usuario en sesión, no lo dejes registrar la oferta
if (!isset($_SESSION['idUsuario'])) {
    echo "Error: Debes iniciar sesión para publicar una oferta.";
    exit();
}

// 1. CAPTURAMOS EL ID DEL USUARIO DESDE LA SESIÓN ACTIVA
$usuarios_id = $_SESSION['idUsuario'];

// Captura de datos enviados desde el formulario de oferta laboral
$nombre_empresa      = $_POST["nombreEmpresa"];
$sector_economico    = $_POST["idSectorEconomico"];
$estado_oferta       = $_POST["estadoOferta"];
$tipo_contrato       = $_POST["tipoContrato"];
$cargo_ocupar        = $_POST["cargoOcupar"];
$funciones_realizar  = $_POST["funciones"];
$perfil_requerido    = $_POST["perfilRequerido"];
$experiencia_minima  = $_POST["experienciaMinima"];
$correo_contacto     = $_POST["correoContacto"];
$numero_contacto     = $_POST["numeroContacto"];
$especificaciones    = $_POST["specificaciones"];

// Consulta SQL directa con las nuevas columnas incluidas (Asegúrate de que coincidan con tu tabla 'oferta_laboral')
$sql = "INSERT INTO OfertaLaboral (Usuarios_id, NombreEmpresa, SectorEconomico_id, Estado, TipoContrato, Cargo, Funciones, PerfilRequerido, ExperienciaMinima, CorreoContacto, TelContacto, Especificaciones) 
VALUES ('$usuarios_id','$nombre_empresa', '$sector_economico', '$estado_oferta', '$tipo_contrato', '$cargo_ocupar', '$funciones_realizar', '$perfil_requerido', '$experiencia_minima', '$correo_contacto', '$numero_contacto', '$especificaciones')";

$resultado = mysqli_query($conexionbd, $sql);

// Redirección o manejo de errores tal como en tu ejemplo
if ($resultado) {
    header("Location: ../../vista/gestionarofertaslab/listarofertaslab.php");
} else {
    echo "Error al insertar datos: " . mysqli_error($conexionbd);
}
?>