<?php

try {
    // 1. Inclusión de la conexión a la base de datos
    include("../../Modelo/conexion.php");
    
    // 2. Captura del ID de la oferta enviado por la URL
    $codigo_oferta = $_GET["variable_enviada"];

    // 3. Sentencia SQL para eliminar la oferta específica
    $sql = "DELETE FROM OfertaLaboral WHERE idOfertaLaboral = " . $codigo_oferta;
    mysqli_query($conexionbd, $sql);
    
    // 4. Alerta de éxito y redirección automática al listado
    echo "<script>
            alert('La oferta laboral fue eliminada correctamente.');
            window.location.href = '../../Vista/gestionarofertaslab/listarofertaslab.php';
          </script>";

} catch (mysqli_sql_exception $e) {
    // 5. Captura del error en caso de restricción de integridad relacional
    echo "<script>
            alert('No se puede eliminar esta oferta laboral porque ya cuenta con postulaciones o procesos asociados.');
            window.location.href = '../../Vista/gestionarofertaslab/listarofertaslab.php';
          </script>";
}

?>