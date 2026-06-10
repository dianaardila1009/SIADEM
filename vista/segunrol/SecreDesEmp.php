<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIADEM - Inicio Secretaría de Desarrollo Empresarial</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../../assets/css/segunrol/Secretariaemp.css">
</head>

<body>

    <nav class="navbar navbar-expand-xl navbar-custom sticky-top">
        <div class="container-fluid">
            <a class="nav-link nav-icon-link text-danger me-2" href="../../controlador/cerrar_sesion/cerrar_sesion.php" title="Cerrar Sesión">
                <i class="fas fa-sign-out-alt"></i>
                <span>Salir</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBarSiadem">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse text-center" id="navBarSiadem">
                <div class="navbar-nav mx-auto align-items-center">
                    <a class="nav-link nav-icon-link px-3" href="ayuda.php">
                        <i class="far fa-comments"></i> Ayuda, Comentarios
                    </a>
                    <a class="nav-link nav-icon-link px-3" href="informacion.php">
                        <i class="fas fa-book-open"></i> Agregar Sectores
                    </a>
                    <a class="nav-link nav-icon-link px-3 active text-primary" href="reportes_diferencias.php">
                        <i class="fas fa-flag"></i> Reportes de Diferencias
                    </a>
                    <a class="nav-link nav-icon-link px-3" href="consultas.php">
                        <i class="fas fa-spinner fa-spin"></i> Consulta Ofertas
                    </a>
                    
                    <div class="px-4 d-none d-xl-block">
                        <img src="../../assets/img/logoSIADEM.png" alt="SIADEM" style="max-height: 55px;" onerror="this.src='https://via.placeholder.com/120x50?text=SIADEM'">
                    </div>
                    
                    <a class="nav-link nav-icon-link px-3" href="inicio.php">
                        <i class="fas fa-home"></i> Inicio
                    </a>
                </div>

                <div class="d-flex align-items-center justify-content-center gap-3 mt-3 mt-xl-0">
                    <div class="role-profile text-end">
                        <span class="d-block small text-muted fw-bold text-uppercase">Secretaría DES <i class="fas fa-caret-down"></i></span>
                        <span class="badge bg-primary" style="font-size: 0.75rem;">Secretaría Desarrollo Empresarial</span>
                    </div>
                    <div class="ps-2 border-start">
                        <img src="../../assets/img/mintrabajo.png" alt="Trabajo" style="max-height: 45px;" onerror="this.src='https://via.placeholder.com/100x40?text=Trabajo'">
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4 px-4">
        <div class="row g-4">
            
            <div class="col-12 col-md-3">
                <div class="welcome-section">
                    <div class="input-group mb-4 shadow-sm">
                        <span class="input-group-text bg-white border-end-0 search-box"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 search-box" placeholder="Buscar...">
                    </div>
                    
                    <h2 class="text-secondary fw-bold">Bienvenido a</h2>
                    <h1 class="text-primary fw-extrabold display-5 mb-3" style="font-weight: 800;">SIADEM</h1>
                    <a href="acercade.php" class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm">Conoce más</a>
                </div>
            </div>

            <div class="col-12 col-md-5">
                <div class="card card-custom p-4 text-center h-100">
                    <h4 class="text-secondary fw-bold mb-3"><i class="fas fa-video me-2 text-primary"></i> Consultar Ofertas <span class="text-muted d-block small">Tutorial</span></h4>
                    
                    <div class="video-container shadow-sm">
                        <video controls class="w-100 h-100 rounded" poster="../../assets/img/consultarofertaseduylab.jpg" >
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card card-custom p-4 text-center h-100 d-flex flex-column justify-content-center align-items-center">
                    <div class="mb-2 alert-indicator">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3 class="text-muted fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Genera</h3>
                    
                    <form action="procesar_reporte.php" method="POST">
                        <button type="submit" name="btn_generar_diferencias" class="btn btn-reporte text-uppercase shadow">
                            <i class="fas fa-sync-alt me-2"></i> Reporte Diferencias
                        </button>
                    </form>
                    
                    <p class="text-muted small mt-3 italic"><i class="fas fa-hand-pointer text-primary"></i> Aquí daremos clic para cruzar oferta y demanda.</p>
                </div>
            </div>

        </div>

        <div class="row mt-5 g-4 align-items-end">
            <div class="col-12 col-md-4 text-center">
                <h5 class="text-secondary fw-bold mb-2"><i class="fas fa-chart-bar me-2"></i> Estadísticas Ofertas</h5>
                <div class="chart-placeholder">
                    <div class="text-center">
                        <i class="fas fa-chart-bar fa-3x mb-2 text-muted"></i>
                        <p class="m-0 small fw-bold text-primary">Estadísticas de Sectores</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4 text-center mb-3">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 bg-white rounded-pill shadow-sm border">
                    <i class="fas fa-graduation-cap text-primary"></i>
                    <span class="fw-bold text-secondary small" style="letter-spacing: 0.5px;">SIADEM</span>
                </div>
            </div>

            <div class="col-12 col-md-4 text-center">
                <h5 class="text-secondary fw-bold mb-2"><i class="fas fa-chart-line me-2"></i> Tendencia Laboral</h5>
                <div class="chart-placeholder">
                    <div class="text-center">
                        <i class="fas fa-chart-line fa-3x mb-2 text-muted"></i>
                        <p class="m-0 small fw-bold text-primary">Demanda del Mercado</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5 border-top pt-3 pb-3 bg-white text-center rounded-top">
            <div class="col-12">
                <span class="footer-banner text-muted text-uppercase">
                    SIADEM © 2026 | Sistema de Articulación de la Educación Superior y la Demanda del Mercado Laboral - Boyacá
                </span>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>