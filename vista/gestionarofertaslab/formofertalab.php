<?php
session_start();
include("../../Modelo/conexion.php");

// Si no existe la sesión del usuario, lo saca al login inmediatamente
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../../vista/loginSIADEM.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIADEM - Formulario de Oferta Laboral</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/gestionarofertaslab/formofertalab.css">
</head>
<body class="bg-blue-gradient">

    <header class="py-3 shadow-sm bg-white border-bottom">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-center">
                <div class="col-3 text-center">
                    <img class="tam-img" src="../../assets/img/mintrabajo.png">
                </div>
                <div class="col-6 text-center">
                    <img class="tam-img2" src="../../assets/img/logoSIADEM.png">
                </div>
                <div class="col-3 text-center text-md-end">
                    <a href="../segunrol/Empresa.php" class="btn btn-outline-primary btn-sm fw-bold">Volver al Inicio</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <div class="card-formulario p-4 p-md-5 shadow-lg">
            
            <div class="text-center mb-4">
                <h1 class="text-primary display-6 fw-bold">Formulario de Oferta Laboral</h1>
                <h3 class="h5 text-secondary">Datos sobre la vacante</h3>
                <p class="text-accent small fw-bold">*Por favor llenar todos los campos, son obligatorios</p>
            </div>

            <form action="../../controlador/gestionarofertalab/agregarofertalab.php" method="post">
                
                <div class="row g-4 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre de la Empresa</label>
                        <input type="text" class="form-control" name="nombreEmpresa" placeholder="Ej: Clínica Los Andes" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Sector Económico</label>
                        <select class="form-select" name="idSectorEconomico" required>
                            <option value="" selected disabled>Seleccione el sector...</option>
                            <?php
                            $querySectores = "SELECT idSectorEconomico, NombreSector FROM SectorEconomico ORDER BY NombreSector ASC";
                            $resultadoSectores = mysqli_query($conexionbd, $querySectores);

                            if ($resultadoSectores && mysqli_num_rows($resultadoSectores) > 0) {
                                while ($sector = mysqli_fetch_assoc($resultadoSectores)) {
                                    echo "<option value='" . $sector['idSectorEconomico'] . "'>" . htmlspecialchars($sector['NombreSector']) . "</option>";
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
                            <option value="" selected disabled>Seleccione el estado...</option>
                            <option value="Abierta">Abierta</option>
                            <option value="Cerrada">Cerrada</option>
                            <option value="En Pausa">En Pausa</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tipo de Contrato</label>
                        <select class="form-select" name="tipoContrato" required>
                            <option value="" selected disabled>Seleccione el contrato...</option>
                            <option value="Indefinido">Indefinido</option>
                            <option value="Fijo">Fijo</option>
                            <option value="OPS">OPS</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Cargo a Ocupar</label>
                        <input type="text" class="form-control" name="cargoOcupar" placeholder="Ej: Auxiliar Administrativo" required>
                    </div>
                </div>

                <div class="row g-4 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Funciones a Realizar</label>
                        <textarea class="form-control" name="funciones" rows="3" placeholder="Describa detalladamente las tareas a realizar..." required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Perfil Requerido</label>
                        <textarea class="form-control" name="perfilRequerido" rows="3" placeholder="Describa los estudios, conocimientos o habilidades necesarias..." required></textarea>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Experiencia Mínima</label>
                        <select class="form-select" name="experienciaMinima" required>
                            <option value="" selected disabled>Seleccione el tiempo...</option>
                            <option value="Sin experiencia">Sin experiencia</option>
                            <option value="6 meses">6 meses</option>
                            <option value="1 año">1 año</option>
                            <option value="2 años">2 años</option>
                            <option value="3 años">3 años</option>
                            <option value="5 años">5 años</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Correo de Contacto</label>
                        <input type="email" class="form-control" name="correoContacto" placeholder="Ej: contacto@empresa.com" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Número de Contacto</label>
                        <input type="tel" class="form-control" name="numeroContacto" placeholder="Ej: 3101234567" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label">Especificaciones, Comentarios</label>
                        <textarea class="form-control" name="specificaciones" rows="3" placeholder="Escriba aquí detalles o beneficios adicionales de la vacante laboral..." required></textarea>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-publicar shadow rounded-3 mb-3">Publicar la Oferta Laboral</button>
                    <div class="d-flex justify-content-center align-items-center gap-1 mt-2">
                        <img src="../../assets/img/logoSIADEM.png" style="width: 25px; height: auto;">
                        <span class="fw-bold text-dark small footer-brand-text">SIADEM</span>
                    </div>
                </div>

            </form>
        </div>
    </main>

    <footer class="footer-neutral-dark text-center py-3 border-top border-secondary">
        <p class="mb-0 small text-white-50">SIADEM © 2026 | Vinculación del sector laboral y productivo</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>