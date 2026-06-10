<?php
session_start();

if (isset($_SESSION['idUsuario'])) {
    $nombreUsuario = isset($_SESSION['Nombre']) ? $_SESSION['Nombre'] : "Usuario";
} else {
    // Si alguien intenta entrar a la fuerza sin loguearse, lo devolvemos al login
    header("Location: ../../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>SIADEM - Inicio Usuario Natural</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/segunrol/Usuarionatural.css">
</head>

<body class="bg-blue-abstract">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-2 custom-nav">
        <div class="container-fluid px-4">
            <a class="nav-link text-dark fs-4 me-3" href="" title="Cerrar Sesión">
                <i class="fas fa-sign-out-alt fa-flip-horizontal"></i>
            </a>

            <button class="navbar-toggler" type="text" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 text-center gap-4 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link text-center nav-icon-link" href="#">
                            <i class="fas fa-question-circle d-block fs-4 text-secondary"></i>
                            <span class="small-text">Ayuda / Comentarios</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-center nav-icon-link" href="#">
                            <i class="fas fa-book-open d-block fs-4 text-secondary"></i>
                            <span class="small-text">Información Relevante</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-center nav-icon-link" href="../gestionarofertaslab/consultarofertaslab.php">
                            <i class="fas fa-spinner d-block fs-4 text-secondary"></i>
                            <span class="small-text">Consulta Ofertas<br>Laborales</span>
                        </a>
                    </li>
                </ul>

                <div class="mx-auto text-center my-2 my-lg-0">
                    <img src="../../assets/img/logoSIADEM.png" alt="SIADEM" class="nav-logo-siadem">
                </div>

                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-center gap-4 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link nav-icon-link" href="#">
                            <i class="fas fa-home d-block fs-4 text-secondary"></i>
                            <span class="small-text">Inicio</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        
                            <i class="fas fa-user-circle d-block fs-4 text-primary"></i>
                            <span class="fw-bold text-dark d-block"><?php echo $nombreUsuario; ?></span>
                            <span class="text-danger extra-small-text d-block">Usuario Natural</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Mi Perfil</a></li>
                            <li><a class="dropdown-item" href="#">Mis Postulaciones</a></li>
                            <li><a class="dropdown-item text-dang<a class="nav-link dropdown-toggle text-center user-profile-link" href="#" role="button" data-bs-toggle="dropdown">er" href="../../controlador/cerrar_sesion/cerrar_sesion.php">Cerrar Sesión</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-2">
                        <img src="../../assets/img/mintrabajo.png" alt="Educación" class="nav-logo-edu">
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container-fluid mt-5 px-md-5">
        
        <div class="row mb-4">
            <div class="col-12 text-center text-lg-start ps-lg-5 justify-content-center">
                <h1 class="welcome-title text-dark text-center mb-5">¡Hola <?php echo $nombreUsuario; ?>!, ¿En qué podemos ayudarte?</h1>
            </div>
        </div>

        <div class="row align-items-start g-4">
            
            <div class="col-lg-5 ps-lg-5">
                
                <div class="input-group mb-4 custom-search shadow-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0" placeholder="Buscar">
                </div>

                <div class="mb-5 py-2">
                    <h2 class="brand-welcome-title mb-3">Bienvenid@ a<br><span class="text-primary fw-bold">SIADEM</span></h2>
                    <a href="#" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm">Conoce más</a>
                </div>

                <div class="card card-tutorial border-0 shadow-sm p-3">
                    <h5 class="card-title text-center text-primary fw-bold mb-3">¡Tutorial Consulta Ofertas!</h5>
                    <div class="ratio ratio-16x9 video-placeholder bg-dark rounded">
                        <div class="d-flex align-items-center justify-content-center text-white">
                            <video controls class="w-100 h-100 rounded" poster="../../assets/img/consultarofertaseduylab.jpg" >
                            <source src="assets/video/tutorial_oferta.mp4" type="video/mp4">
                            <i class="fas fa-play-circle fa-3x text-light-50 cursor-pointer"></i>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted mb-1 fw-semibold small">Más Info Aquí Abajo</p>
                    <i class="fas fa-chevron-down text-dark bounce-animation"></i>
                </div>
            </div>

            <div class="col-lg-7 px-md-5 text-center">
                <h3 class="section-offers-title mb-5 mt-5">OFERTAS A CONSULTAR:</h3>

                <div class="row g-4 justify-content-center">
                    <div class="col-sm-6 col-md-5">
                        <a href="../gestionarofertaslab/listarofertaslab.php" class="card card-selection shadow border-0 p-4 d-block text-decoration-none text-dark">
                            <div class="icon-wrapper mb-3">
                                <i class="fas fa-building fa-4x text-dark"></i>
                            </div>
                            <h4 class="card-selection-title text-uppercase border-bottom pb-2 mb-3">Laborales</h4>
                            <span class="btn btn-outline-dark btn-sm rounded-pill px-3 py-1">Consulta</span>
                        </a>
                    </div>

                    <div class="col-sm-6 col-md-5">
                        <a href="#" class="card card-selection shadow border-0 p-4 d-block text-decoration-none text-dark">
                            <div class="icon-wrapper mb-3">
                                <i class="fas fa-school fa-4x text-dark"></i>
                            </div>
                            <h4 class="card-selection-title text-uppercase border-bottom pb-2 mb-3">Educativas</h4>
                            <span class="btn btn-outline-dark btn-sm rounded-pill px-3 py-1">Consulta</span>
                        </a>
                    </div>
                </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>

</body>
</html>