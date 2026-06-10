<?php
// ==========================================================================
// 1. CONTROLADOR / LOGICA DE PROCESAMIENTO (Filtros e Inserción)
// ==========================================================================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("../../Modelo/conexion.php");

// Validar que el usuario tenga sesión activa para recuperar su ID
$usuario_id_sesion = isset($_SESSION['idUsuario']) ? $_SESSION['idUsuario'] : 0;

// --- ACCIÓN: PROCESAR POSTULACIÓN CUANDO SE PRESIONA EL BOTÓN (Sin JavaScript) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_postularme'])) {
    $oferta_id_postular = mysqli_real_escape_string($conexionbd, $_POST['oferta_id']);
    
    if ($usuario_id_sesion > 0) {
        // Verificar primero que no exista ya la postulación (Evita duplicados al recargar)
        $check_existe = mysqli_query($conexionbd, "SELECT idPostulacionOferta FROM PostulacionOferta WHERE OfertaLaboral_id = '$oferta_id_postular' AND Usuarios_id = '$usuario_id_sesion'");
        
        if (mysqli_num_rows($check_existe) == 0) {
            // Insertar en la tabla PostulacionOferta. (idPostulacionOferta es auto_increment, FechaPostulacion se asigna actual en BD, Estado es 'Pendiente')
            $sql_insertar = "INSERT INTO PostulacionOferta (OfertaLaboral_id, Usuarios_id, EstadoPostulacion) 
                             VALUES ('$oferta_id_postular', '$usuario_id_sesion', 'Pendiente')";
            mysqli_query($conexionbd, $sql_insertar);
        }
    }
}

// --- LOGICA DE LOS FILTROS DE BÚSQUEDA ---
$filtrarSector     = isset($_GET['filter_sector']) ? $_GET['filter_sector'] : '';
$buscarCargo       = isset($_GET['search_cargo']) ? mysqli_real_escape_string($conexionbd, $_GET['search_cargo']) : '';
$filtrarContrato   = isset($_GET['filter_contrato']) ? mysqli_real_escape_string($conexionbd, $_GET['filter_contrato']) : '';
$filtrarExperiencia = isset($_GET['filter_experiencia']) ? mysqli_real_escape_string($conexionbd, $_GET['filter_experiencia']) : '';

$sql = "SELECT o.*, s.NombreSector 
        FROM OfertaLaboral o 
        INNER JOIN SectorEconomico s ON o.SectorEconomico_id = s.idSectorEconomico
        WHERE o.Estado = 'Abierta'";

if (!empty($filtrarSector)) { $sql .= " AND o.SectorEconomico_id = '$filtrarSector'"; }
if (!empty($buscarCargo)) { $sql .= " AND (o.Cargo LIKE '%$buscarCargo%' OR o.NombreEmpresa LIKE '%$buscarCargo%')"; }
if (!empty($filtrarContrato)) { $sql .= " AND o.TipoContrato = '$filtrarContrato'"; }
if (!empty($filtrarExperiencia)) { $sql .= " AND o.ExperienciaMinima = '$filtrarExperiencia'"; }

$sql .= " ORDER BY o.idOfertaLaboral DESC";
$resultado = mysqli_query($conexionbd, $sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>SIADEM - Buscar Ofertas Laborales</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <link rel="stylesheet" href="../../assets/css/gestionarofertaslab/listarofertaslab.css">
    
    <style>
        .content-card { border-radius: 12px; overflow: hidden; }
        .table-custom th { font-family: 'Montserrat', sans-serif; font-size: 0.85rem; letter-spacing: 0.5px; }
        .form-label { font-size: 0.8rem; margin-bottom: 0.4rem; }
    </style>
</head>

<body class="bg-blue-gradient">

    <header class="py-3 shadow-sm bg-white border-bottom">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-center">
                <div class="col-3 text-center">
                    <img class="header-logo-fit" src="../../assets/img/mintrabajo.png" style="max-height: 65px; object-fit: contain;">
                </div>
                <div class="col-6 text-center">
                    <img class="header-logo-fit" src="../../assets/img/logoSIADEM.png" style="max-height: 65px; object-fit: contain;">
                </div>
                <div class="col-3 text-center text-md-end">
                    <a href="../usuarios/inicio_usuario_natural.php" class="btn btn-outline-primary btn-sm fw-bold">Volver al Inicio</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid mt-4 px-4">
        
        <div class="card shadow border-0 mb-4 content-card">
            <div class="card-body p-4">
                <h5 class="text-primary fw-bold mb-3"><i class="fas fa-search-plus me-2"></i> Panel de Búsqueda y Filtros Avanzados</h5>
                
                <form action="" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary small">Sector Económico:</label>
                        <select class="form-select" name="filter_sector">
                            <option value="">-- Todos los Sectores --</option>
                            <?php
                            $querySec = "SELECT idSectorEconomico, NombreSector FROM SectorEconomico ORDER BY NombreSector ASC";
                            $resSec = mysqli_query($conexionbd, $querySec);
                            while ($sec = mysqli_fetch_assoc($resSec)) {
                                $selected = ($sec['idSectorEconomico'] == $filtrarSector) ? 'selected' : '';
                                echo "<option value='" . $sec['idSectorEconomico'] . "' $selected>" . htmlspecialchars($sec['NombreSector']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary small">¿Qué cargo buscas?</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="fas fa-briefcase"></i></span>
                            <input type="text" class="form-control" name="search_cargo" placeholder="Ej: Desarrollador..." value="<?php echo htmlspecialchars($buscarCargo); ?>">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-secondary small">Tipo de Contrato:</label>
                        <select class="form-select" name="filter_contrato">
                            <option value="">-- Todos --</option>
                            <option value="Término Fijo" <?php echo ($filtrarContrato == 'Término Fijo') ? 'selected' : ''; ?>>Término Fijo</option>
                            <option value="Término Indefinido" <?php echo ($filtrarContrato == 'Término Indefinido') ? 'selected' : ''; ?>>Término Indefinido</option>
                            <option value="Obra o Labor" <?php echo ($filtrarContrato == 'Obra o Labor') ? 'selected' : ''; ?>>Obra o Labor</option>
                            <option value="Prestación de Servicios" <?php echo ($filtrarContrato == 'Prestación de Servicios') ? 'selected' : ''; ?>>Prestación de Servicios</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-secondary small">Experiencia:</label>
                        <select class="form-select" name="filter_experiencia">
                            <option value="">-- Todas --</option>
                            <option value="Sin Experiencia" <?php echo ($filtrarExperiencia == 'Sin Experiencia') ? 'selected' : ''; ?>>Sin Experiencia</option>
                            <option value="6 Meses" <?php echo ($filtrarExperiencia == '6 Meses') ? 'selected' : ''; ?>>6 Meses</option>
                            <option value="1 Año" <?php echo ($filtrarExperiencia == '1 Año') ? 'selected' : ''; ?>>1 Año</option>
                            <option value="2 Años" <?php echo ($filtrarExperiencia == '2 Años') ? 'selected' : ''; ?>>2 Años</option>
                            <option value="Más de 3 Años" <?php echo ($filtrarExperiencia == 'Más de 3 Años') ? 'selected' : ''; ?>>Más de 3 Años</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-bold w-100">
                            <i class="fas fa-filter"></i> Buscar
                        </button>
                        <?php if (!empty($filtrarSector) || !empty($buscarCargo) || !empty($filtrarContrato) || !empty($filtrarExperiencia)): ?>
                            <a href="consultarofertas.php" class="btn btn-outline-secondary fw-bold"><i class="fas fa-sync-alt"></i></a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow border-0 content-card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                <h3 class="mb-0 fs-4 panel-title"><i class="fas fa-list-ul me-2"></i> Ofertas Laborales Encontradas</h3>
                <a href="../../informes/reporteposoferta.php?filter_sector=<?php echo urlencode($filtrarSector); ?>&search_cargo=<?php echo urlencode($buscarCargo); ?>&filter_contrato=<?php echo urlencode($filtrarContrato); ?>&filter_experiencia=<?php echo urlencode($filtrarExperiencia); ?>" target="_blank" class="btn btn-danger btn-sm fw-bold shadow-sm">
                    <i class="fas fa-file-pdf me-1"></i> Descargar PDF
                </a>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped table-bordered align-middle small table-custom">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Empresa</th>
                                <th>Sector Económico</th>
                                <th>Cargo a Ocupar</th>
                                <th>Contrato</th>
                                <th>Experiencia Mínima</th>
                                <th>Contacto</th>
                                <th>Acción</th>
                                <th>Estado Postulación</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($resultado && mysqli_num_rows($resultado) > 0) {
                                while ($fila = mysqli_fetch_assoc($resultado)) {
                                    $id_oferta = $fila["idOfferLaboral"] ?? $fila["idOfertaLaboral"];
                                    
                                    // Validar si el usuario en sesión ya tiene un registro en PostulacionOferta para esta vacante
                                    $check_sql = "SELECT EstadoPostulacion FROM PostulacionOferta WHERE OfertaLaboral_id = '$id_oferta' AND Usuarios_id = '$usuario_id_sesion'";
                                    $check_res = mysqli_query($conexionbd, $check_sql);
                                    $ya_postulado = ($check_res && mysqli_num_rows($check_res) > 0);
                                    $estado_actual = $ya_postulado ? mysqli_fetch_assoc($check_res)['EstadoPostulacion'] : '';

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
                                    
                                    // COLUMNA ACCIÓN (Manejo puro con formulario HTML POST)
                                    echo "<td class='text-center'>";
                                    if ($ya_postulado) {
                                        echo "<button class='btn btn-secondary btn-sm fw-bold px-3' disabled><i class='fas fa-check-circle'></i> Postulado</button>";
                                    } else {
                                        echo "<form action='' method='POST' style='display:inline;'>
                                                <input type='hidden' name='oferta_id' value='".$id_oferta."'>
                                                <button type='submit' name='btn_postularme' class='btn btn-success btn-sm shadow-sm fw-bold px-3'>
                                                    <i class='fas fa-paper-plane'></i> Postularme
                                                </button>
                                              </form>";
                                    }
                                    echo "</td>";

                                    // COLUMNA ESTADO POSTULACIÓN (A la derecha de acción)
                                    echo "<td class='text-center fw-bold'>";
                                    if ($ya_postulado) {
                                        $badge_class = ($estado_actual == 'Pendiente') ? 'bg-warning text-dark' : 'bg-success';
                                        echo "<span class='badge ".$badge_class."'>".htmlspecialchars($estado_actual)."</span>";
                                    } else {
                                        echo "<span class='text-muted small italic'>Sin postular</span>";
                                    }
                                    echo "</td>";

                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center text-muted py-4 fw-semibold'>No se encontraron ofertas laborales que coincidan con tus criterios de búsqueda.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card-footer text-end text-muted py-3 bg-white">
                <small class="footer-text">SIADEM © 2026 | Vinculación del sector laboral y productivo</small>
            </div>
        </div>
    </div>

</body>
</html>