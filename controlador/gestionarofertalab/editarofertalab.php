<?php
include("../../Modelo/conexion.php");

// Captura del ID de la oferta (Llave primaria oculta en el formulario)
$idOferta = $_POST['idOferta']; 

// Captura de los nuevos datos modificados en el formulario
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

// Consulta SQL estructurada exactamente como tu ejemplo para actualizar (UPDATE)
$sql = "UPDATE OfertaLaboral SET 
            NombreEmpresa = '$nombre_empresa', 
            SectorEconomico_id = '$sector_economico', 
            Estado = '$estado_oferta', 
            TipoContrato = '$tipo_contrato', 
            Cargo = '$cargo_ocupar', 
            Funciones = '$funciones_realizar', 
            PerfilRequerido = '$perfil_requerido', 
            ExperienciaMinima = '$experiencia_minima', 
            CorreoContacto = '$correo_contacto', 
            TelContacto = '$numero_contacto', 
            Especificaciones = '$especificaciones' 
            WHERE idOfertaLaboral = '$idOferta'";

$resultado = mysqli_query($conexionbd, $sql);

// Validación del resultado y redirección idéntica a tu ejemplo
if ($resultado === TRUE) {
    header("Location: ../../vista/gestionarofertaslab/listarofertaslab.php");
} else {
    echo "Error: Datos NO actualizados. " . mysqli_error($conexionbd);
}
?>