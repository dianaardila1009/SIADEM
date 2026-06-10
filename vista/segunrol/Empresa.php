<?php
session_start();

// Control de seguridad: Si no hay sesión iniciada, redirige al login
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../../vista/login.php");
    exit();
}

// Capturamos el nombre completo almacenado en la sesión desde el controlador
$nombreUsuario = $_SESSION['Nombre']; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIADEM - Empresa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/segunrol/Empresa.css">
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
                <div class="col-2 col-md-2 text-center text-md-end">
                    <div class="dropdown d-inline-block bg-white px-3 py-1 rounded shadow-sm custom-profile-box">
                        <a class="nav-link dropdown-toggle d-flex flex-column align-items-center align-items-md-end text-decoration-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person-circle text-dark" viewBox="0 0 16 16">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                                </svg>
                                <span class="fw-bold text-primary small text-uppercase"><?php echo htmlspecialchars($nombreUsuario); ?></span>
                            </div>
                            <span class="text-danger fw-semibold" style="font-size: 0.72rem; margin-top: -3px; letter-spacing: 0.3px;">Empresa</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li><a class="dropdown-menu-item small px-3 py-2 text-dark d-block text-decoration-none" href="#">Mi Perfil</a></li>
                            <li><a class="dropdown-menu-item small px-3 py-2 text-dark d-block text-decoration-none" href="#">Configuración</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-menu-item small px-3 py-2 text-danger d-block text-decoration-none fw-bold" href="../../controlador/cerrar_sesion.php">Cerrar Sesión</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <nav class="container mt-4 nav-icons">
        <div class="row g-3 align-items-center justify-content-center">
            
            <div class="col-7 col-md-10">
                <div class="row g-3 justify-content-start justify-content-md-start text-center text-md-start">
                    <div class="col-3 col-sm-3 text-center">
                        <img src="../../assets/img/inicio.png" alt="" class="rounded-circle bg-white"><br>
                        <a href="../../index.html" class="text-decoration-none text-white fw-bold">Inicio</a>
                    </div>
                    <div class="col-4 col-sm-2 text-center">
                        <img src="../../assets/img/crearofertalab.png" alt="" class="rounded-circle bg-white"><br>
                        <a href="../gestionarofertaslab/formofertalab.php" class="text-decoration-none text-white fw-bold">Publica tu oferta</a>
                    </div>
                      <div class="col-4 col-sm-2 text-center">
                        <img src="../../assets/img/consultarofertas.png" alt="" class="rounded-circle bg-white"><br>
                        <a href="../gestionarofertaslab/listarofertaslab.php" class="text-decoration-none text-white fw-bold">Consulta tus ofertas</a>
                    </div>
                    <div class="col-4 col-sm-2 text-center">
                        <img src="../../assets/img/ayuda.png" alt="" class="rounded-circle bg-white"><br>
                        <a href="#" class="text-decoration-none text-white fw-bold">Ayuda y Comentarios</a>
                    </div>
                    <div class="col-4 col-sm-3 text-center">
                        <img src="../../assets/img/inforelevante.png" alt="" class="rounded-circle bg-white"><br>
                        <a href="#" class="text-decoration-none text-white fw-bold">Información Relevante</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        <div class="row align-items-stretch g-4">
            
            <div class="col-md-3 d-flex flex-column justify-content-center text-center text-md-start">
                <h2 class="h5 text-info opacity-75">Bienvenid@ a</h2>
                <h1 class="display-5 text-white fw-bold mb-1">SIADEM</h1>
                <p class="text-white fw-semibold fs-5 mb-3">Hola, <?php echo htmlspecialchars($nombreUsuario); ?></p>
                <p class="text-white-50 small">Gestiona tus vacantes, revisa métricas regionales y conecta con el talento humano de Boyacá.</p>
                <a href="#" class="text-decoration-none text-white mt-3">
                    <div class="masinfo mx-auto mx-md-0 shadow">
                        <h5 class="fs-6">Conoce más Información</h5>
                    </div>
                </a>
            </div>
            
            <div class="col-md-5 text-center d-flex flex-column justify-content-center bg-dark-opacity">
                <div class="tutorialoferta p-3 rounded-3 border border-secondary shadow-sm">
                    <h3 class="h4 text-white mb-3">¿Como Crear Una Oferta Laboral?</h3>
                    <h5 class="text-info fs-6 mb-3">Tutorial</h5>
                    
                    <div class="video-container mx-auto border rounded bg-black shadow">
                        <video controls class="w-100 h-100 rounded" poster="../../assets/img/Oferta-de-Trabajo.jpg" >
                            <source src="assets/video/tutorial_oferta.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 text-center">
                <div class="card-objetivos p-4 shadow-lg text-dark d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="h4 text-primary fw-bold">Publica tu oferta LABORAL</h2>
                        <p class="fs-6 text-muted mt-2">Completa el formulario estratégico para vincular las vacantes requeridas por el sector productivo.</p>
                    </div>
                    
                    <div class="my-2 border-top pt-2">
                        <span class="text-muted d-block small mb-1 fw-bold">¿Quieres Obtener Estadisticas?</span>
                        <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.3/dist/dotlottie-wc.js" type="module"></script>
                        <dotlottie-wc src="../../assets/img/estadisticas2.lottie" style="width: 180px; height: 180px;" autoplay loop></dotlottie-wc>
                    </div>
                    
                    <div class="d-flex justify-content-center align-items-center w-100 mt-2">
                        <a href="../gestionarofertaslab/formofertalab.php" class="text-decoration-none text-white">
                            <div class="masinfo shadow" style="width: 180px; height: 45px; background-color: #002794;">
                                <h5 class="fs-6">Publica tu oferta</h5>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="footer-neutral-dark py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-md-3 text-center text-md-start">
                    <img src="../../assets/img/logoSIADEM.png" style="width: 100px;">
                    <p class="text-white-50 mt-2">SIADEM © 2026</p>
                </div>
                
                <div class="col-12 col-md-6 text-center text-white">
                    <h2 class="fs-4">Contáctanos:</h2>
                    <div class="my-3">
                        <a href="https://www.facebook.com/..." target="_blank"><img class="redsocial" src="../../assets/img/Facebook_logo.png" alt="FB"></a>
                        <a href="https://www.instagram.com/..." target="_blank"><img class="redsocial" src="../../assets/img/Instagram_logo.png" alt="IG"></a>
                        <a href="https://wa.me/..." target="_blank"><img class="redsocial" src="../../assets/img/whatsapp_logo.png" alt="WA"></a>
                    </div>
                </div>
                
                <div class="col-12 col-md-3">
                    <h5 class="text-center text-md-start text-white">Secciones</h5>
                    <ul class="nav flex-column text-center text-md-start">
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-white">Información Relevante</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-white">Ayuda, Comentarios</a></li>
                        <li class="nav-item mb-2"><a href="https://ormet.boyaca.gov.co/" class="nav-link p-0 text-white" target="_blank">ORMET Boyacá</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>