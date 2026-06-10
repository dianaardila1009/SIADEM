<?php
session_start();
include("../../Modelo/conexion.php");

// 1. CAPTURAR EL ID DE LA OFERTA ENVIADO DESDE EL LISTADO
if (isset($_GET['variable_enviada'])) {
    $idOfertaEditar = $_GET['variable_enviada'];
    
    // Consulta para traer los datos actuales de esta oferta específica
    $sqlConsulta = "SELECT * FROM OfertaLaboral WHERE idOfertaLaboral = '$idOfertaEditar'";
    $resultadoConsulta = mysqli_query($conexionbd, $sqlConsulta);
    
    if ($resultadoConsulta && mysqli_num_rows($resultadoConsulta) > 0) {
        $oferta = mysqli_fetch_assoc($resultadoConsulta);
    } else {
        echo "Oferta laboral no encontrada.";
        exit();
    }
} else {
    echo "Acceso no autorizado. No se especificó ninguna oferta.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIADEM - Editar Oferta Laboral</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/gestionarofertaslab/formofertalab.css">
</head>
<body class="bg-blue-gradient">

    <header class="py-3 shadow-sm bg-white border-bottom">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-center">
                <div class="col-3 text-center">
                    <img class="tam-img" src="../../assets/img/mintrabajo.png" style="max-height: 65px; object-fit: contain;">
                </div>
                <div class="col-6 text-center">
                    <img class="tam-img2" src="../../assets/img/logoSIADEM.png" style="max-height: 65px; object-fit: contain;">
                </div>
                <div class="col-3 text-center text-md-end">
                    <a href="../segunrol/Empresa.php" class="btn btn-outline-primary btn-sm fw-bold">Volver al Inicio</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <div class="card-formulario p-4 p-md-5 shadow-lg bg-white rounded-3">
            
            <div class="text-center mb-4">
                <h1 class="text-primary display-6 fw-bold">Modificar Oferta Laboral</h1>
                <h3 class="h5 text-secondary">Actualice los datos sobre la vacante</h3>
                <p class="text-accent small fw-bold">*Todos los campos son obligatorios</p>
            </div>

            <form action="../../controlador/gestionarofertalab/editarofertalab.php" method="post">
                
                <input type="hidden" name="idOferta" value="<?php echo $oferta['idOfertaLaboral']; ?>">
                
                <div class="row g-4 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre de la Empresa</label>
                        <input type="text" class="form-control" name="nombreEmpresa" 
                               value="<?php echo htmlspecialchars($oferta['NombreEmpresa']); ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Sector Económico</label>
                        <select class="form-select" name="idSectorEconomico" required>
                            <?php
                            $querySectores = "SELECT idSectorEconomico, NombreSector FROM SectorEconomico ORDER BY NombreSector ASC";
                            $resultadoSectores = mysqli_query($conexionbd, $querySectores);

                            if ($resultadoSectores && mysqli_num_rows($resultadoSectores) > 0) {
                                while ($sector = mysqli_fetch_assoc($resultadoSectores)) {
                                    // Comparamos el id de la oferta con el id del bucle para marcar 'selected'
                                    $selected = ($sector['idSectorEconomico'] == $oferta['SectorEconomico_id']) ? "selected" : "";
                                    echo "<option value='" . $sector['idSectorEconomico'] . "' $selected>" . htmlspecialchars($sector['NombreSector']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row g-4 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Estado de la Oferta</label>
                        <select class="form-select" name="estadoOferta" required>
                            <option value="Abierta" <?php if($oferta['Estado'] == 'Abierta') echo 'selected'; ?>>Abierta</option>
                            <option value="Cerrada" <?php if($oferta['Estado'] == 'Cerrada') echo 'selected'; ?>>Cerrada</option>
                            <option value="En Pausa" <?php if($oferta['Estado'] == 'En Pausa') echo 'selected'; ?>>En Pausa</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tipo de Contrato</label>
                        <select class="form-select" name="tipoContrato" required>
                            <option value="Indefinido" <?php if($oferta['TipoContrato'] == 'Indefinido') echo 'selected'; ?>>Indefinido</option>
                            <option value="Fijo" <?php if($oferta['TipoContrato'] == 'Fijo') echo 'selected'; ?>>Fijo</option>
                            <option value="OPS" <?php if($oferta['TipoContrato'] == 'OPS') echo 'selected'; ?>>OPS</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Cargo a Ocupar</label>
                        <input type="text" class="form-control" name="cargoOcupar" 
                               value="<?php echo htmlspecialchars($oferta['Cargo']); ?>" required>
                    </div>
                </div>

                <div class="row g-4 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Funciones a Realizar</label>
                        <textarea class="form-control" name="funciones" rows="3" required><?php echo htmlspecialchars($oferta['Funciones']); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Perfil Requerido</label>
                        <textarea class="form-control" name="perfilRequerido" rows="3" required><?php echo htmlspecialchars($oferta['PerfilRequerido']); ?></textarea>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Experiencia Mínima</label>
                        <select class="form-select" name="experienciaMinima" required>
                            <option value="Sin experiencia" <?php if($oferta['ExperienciaMinima'] == 'Sin experiencia') echo 'selected'; ?>>Sin experiencia</option>
                            <option value="6 meses" <?php if($oferta['ExperienciaMinima'] == '6 meses') echo 'selected'; ?>>6 meses</option>
                            <option value="1 año" <?php if($oferta['ExperienciaMinima'] == '1 año') echo 'selected'; ?>>1 año</option>
                            <option value="2 años" <?php if($oferta['ExperienciaMinima'] == '2 años') echo 'selected'; ?>>2 años</option>
                            <option value="3 años" <?php if($oferta['ExperienciaMinima'] == '3 años') echo 'selected'; ?>>3 años</option>
                            <option value="5 años" <?php if($oferta['ExperienciaMinima'] == '5 años') echo 'selected'; ?>>5 años</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Correo de Contacto</label>
                        <input type="email" class="form-control" name="correoContacto" 
                               value="<?php echo htmlspecialchars($oferta['CorreoContacto']); ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Número de Contacto</label>
                        <input type="tel" class="form-control" name="numeroContacto" 
                               value="<?php echo htmlspecialchars($oferta['TelContacto']); ?>" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label">Especificaciones, Comentarios</label>
                        <textarea class="form-control" name="specificaciones" rows="3" required><?php echo htmlspecialchars($oferta['Especificaciones']); ?></textarea>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-warning shadow rounded-3 fw-bold mb-3 px-4 py-2">Guardar Cambios</button>
                    <div class="d-flex justify-content-center align-items-center gap-1 mt-2">
                        <img src="../../assets/img/logoSIADEM.png" style="width: 25px; height: auto;">
                        <span class="fw-bold text-dark small footer-brand-text">SIADEM</span>
                    </div>
                </div>

            </form>
        </div>
    </main>

    <footer class="bg-dark text-center py-3 border-top border-secondary text-white-50">
        <p class="mb-0 small">SIADEM © 2026 | Vinculación del sector laboral y productivo</p>
    </footer>

</body>
</html>