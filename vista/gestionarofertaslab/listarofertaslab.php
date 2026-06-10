<?php
session_start(); // Crucial para poder leer el idUsuario que inició sesión
include("../../Modelo/conexion.php");

// CONTROL DE SEGURIDAD: Si no hay usuario en sesión, no lo dejes registrar la oferta
if (!isset($_SESSION['idUsuario'])) {
    echo "Error: Debes iniciar sesión para publicar una oferta.";
    exit();
}

$usuarios_id = $_SESSION['idUsuario'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>SIADEM - Listado de Ofertas Laborales</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/gestionarofertaslab/listarofertaslab.css">
</head>

<body class="bg-blue-gradient">

    <header class="py-3 shadow-sm bg-white border-bottom">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-center">
                <div class="col-3 text-center">
                    <img class="tam-img header-logo-fit" src="../../assets/img/mintrabajo.png" alt="Ministerio de Trabajo">
                </div>
                <div class="col-6 text-center">
                    <img class="tam-img2 header-logo-fit" src="../../assets/img/logoSIADEM.png" alt="Logo SIADEM">
                </div>
                <div class="col-3 text-center text-md-end">
                    <a href="../segunrol/Empresa.php" class="btn btn-outline-primary btn-sm fw-bold">Volver al Inicio</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid mt-5 px-4">
        <div class="card shadow border-0 content-card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                <h3 class="mb-0 fs-4 panel-title"><i class="fas fa-briefcase me-2"></i> Listado de Ofertas Laborales</h3>
               <a href="../../informes/repofertacreada.php" target="_blank" class="btn btn-danger btn-sm fw-bold me-2">
            <i class="fas fa-file-pdf"></i> Descargar Reportes
                </a>
                <a href="./formofertalab.php" class="btn btn-light btn-sm fw-bold text-primary">
                    <i class="fas fa-plus-circle"></i> Nueva Oferta
                </a>
            </div>
            
            <div class="card-body">
                <p class="text-muted sub-text">Vacantes vigentes y registradas en la plataforma estratégica de vinculación laboral.</p>
                
                <div class="table-responsive">
                    <table class="table table-hover table-striped table-bordered align-middle small table-custom">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Empresa</th>
                                <th>Sector Económico</th>
                                <th>Cargo a Ocupar</th>
                                <th>Contrato</th>
                                <th>Experiencia</th>
                                <th>Contacto</th>
                                <th>Estado</th>
                                <th>Acción 1</th>
                                <th>Acción 2</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Inclusión de la conexión
                            include("../../Modelo/conexion.php");
                            
                            /* Consulta SQL intacta con INNER JOIN */
                            $usuarios_id = $_SESSION['idUsuario'];

                            $sql = "SELECT o.*, s.NombreSector 
                                    FROM OfertaLaboral o 
                                    INNER JOIN SectorEconomico s ON o.SectorEconomico_id = s.idSectorEconomico
                                    WHERE o.Usuarios_id = '$usuarios_id'
                                    ORDER BY o.idOfertaLaboral ASC";
                                    
                            $resultado = mysqli_query($conexionbd, $sql);

                            if ($resultado && mysqli_num_rows($resultado) > 0) {
                                while ($fila = mysqli_fetch_assoc($resultado)) {
                                    echo "<tr>";
                                    echo "<td class='fw-bold text-secondary'>" . htmlspecialchars($fila["NombreEmpresa"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($fila["NombreSector"]) . "</td>";
                                    echo "<td class='fw-bold text-primary'>" . htmlspecialchars($fila["Cargo"]) . "</td>";
                                    echo "<td class='text-center'>" . htmlspecialchars($fila["TipoContrato"]) . "</td>";
                                    echo "<td class='text-center'>" . htmlspecialchars($fila["ExperienciaMinima"]) . "</td>";
                                    echo "<td>
                                            <i class='fas fa-envelope text-muted me-1'></i> " . htmlspecialchars($fila["CorreoContacto"]) . "<br>
                                            <i class='fas fa-phone text-muted me-1'></i> " . htmlspecialchars($fila["TelContacto"]) . "
                                          </td>";
                                    
                                    $estado = htmlspecialchars($fila["Estado"]);
                                    $badgeColor = "bg-secondary";
                                    if ($estado == "Abierta") $badgeColor = "bg-success";
                                    if ($estado == "En Pausa") $badgeColor = "bg-warning text-dark";
                                    if ($estado == "Cerrada") $badgeColor = "bg-danger";
                                    
                                    echo "<td class='text-center'><span class='badge " . $badgeColor . "'>" . $estado . "</span></td>";
                                    
                                    echo "<td class='text-center'>
                                            <a href='editarofertalab.php?variable_enviada=" . $fila['idOfertaLaboral'] . "' class='btn btn-warning btn-sm shadow-sm action-btn'>
                                                <i class='fas fa-edit'></i> Editar
                                            </a>
                                          </td>";
                                          
                                    echo "<td class='text-center'>
                                            <a href='../../controlador/gestionarofertalab/eliminaroferta.php?variable_enviada=" . $fila['idOfertaLaboral'] . "' class='btn btn-danger btn-sm shadow-sm action-btn'
                                               onClick='return confirm(\"¿Está seguro de que desea eliminar esta oferta laboral?\");'>
                                                <i class='fas fa-trash-alt'></i> Eliminar
                                            </a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='9' class='text-center text-muted py-4 fw-semibold'>No se encontraron ofertas laborales registradas.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card-footer text-end text-muted py-3 border-0 bg-white-custom">
                <small class="footer-text">SIADEM © 2026 | Vinculación del sector laboral y productivo</small>
            </div>
        </div>
    </div>

</body>
</html>