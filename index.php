<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIADEM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/indexSIADEM.css">
</head>
<body class="bg-blue-gradient">

    <header class="py-3 shadow-sm bg-white border-bottom">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-center">
                <div class="col-4 text-center">
                    <img class="tam-img" src="assets/img/mintrabajo.png">
                </div>
                <div class="col-4 text-center">
                    <img class="tam-img2" src="assets/img/logoSIADEM.png">
                </div>
                <div class="col-4 text-center">   
                    <img class="tam-img3" src="assets/img/mineducacion.png">
                </div>
            </div>
        </div>
    </header>

    <nav class="container mt-4 nav-icons">
        <div class="row g-3 justify-content-center">
            <div class="col-6 col-sm-3 text-center">
                <img src="assets/img/inicio.png" alt="" class="rounded-circle bg-white"><br>
                <a href="contact.asp" class="text-decoration-none text-white fw-bold">Inicio</a>
            </div>
            <div class="col-6 col-sm-3 text-center">
                <img src="assets/img/ayuda.png" alt="" class="rounded-circle bg-white"><br>
                <a href="default.asp" class="text-decoration-none text-white fw-bold">Ayuda</a>
            </div>
            <div class="col-6 col-sm-3 text-center">
                <img src="assets/img/info.png" alt="" class="rounded-circle bg-white"><br>
                <a href="news.asp" class="text-decoration-none text-white fw-bold">Información</a>
            </div>
            <div class="col-6 col-sm-3 text-center">
                <img src="assets/img/login.gif" alt="" class="rounded-circle shadow-sm" style="width: 45px;"><br>
                <a href="vista/loginSIADEM.php" class="text-decoration-none text-white fw-bold">Iniciar sesión</a>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        <div class="row align-items-center g-4 text-center text-md-start">
            <div class="col-md-3">
                <h2 class="h5 text-info opacity-75">Bienvenidos a</h2>
                <h1 class="display-4 text-white fw-bold mb-3">SIADEM</h1>
                <a href="#" class="text-decoration-none text-white">
                    <div class="masinfo mx-auto shadow">
                        <h5 class="fs-6">Conoce más Información</h5>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4 text-center">
                <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.3/dist/dotlottie-wc.js" type="module"></script>
                <dotlottie-wc src="https://lottie.host/adc074e2-7440-4604-ac78-5cb99b3df9de/szRex12iY7.lottie" style="width: 250px;height: 250px;" autoplay loop>
                </dotlottie-wc>
            </div>
            
            <div class="col-md-5 text-center">
                <div class="card-objetivos p-4 shadow-lg text-dark">
                    <h2 class="h3 text-primary">Nuestros Objetivos</h2>
                    <p class="lead fs-6 text-muted">Nuestra plataforma busca generar la articulación entre instituciones educativas, empresas y entidades gubernamentales del departamento de Boyacá.</p>
                    <dotlottie-wc class="" src="assets/img/estadisticas.lottie" style="width: 250px;height: 250px;" autoplay loop>
                    </dotlottie-wc>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer-neutral-dark py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-md-3 text-center text-md-start">
                    <img src="assets/img/logoSIADEM.png" style="width: 100px;">
                    <p class="text-white-50 mt-2">SIADEM © 2026</p>
                </div>
                
                <div class="col-12 col-md-6 text-center text-white">
                    <h2 class="fs-4">Contáctanos:</h2>
                    <div class="my-3">
                        <a href="https://www.facebook.com/..." target="_blank"><img class="redsocial" src="assets/img/Facebook_logo.png" alt=""></a>
                        <a href="https://www.instagram.com/..." target="_blank"><img class="redsocial" src="assets/img/Instagram_logo.png" alt=""></a>
                        <a href="https://wa.me/..." target="_blank"><img class="redsocial" src="assets/img/whatsapp_logo.png" alt=""></a>
                    </div>
                </div>
                
                <div class="col-12 col-md-3">
                    <h5 class="text-center text-md-start text-white">Secciones</h5>
                    <ul class="nav flex-column text-center text-md-start">
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-white">Información Relevante</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-white">Ayuda, Comentarios</a></li>
                        <li class="nav-item mb-2"><a href="" class="nav-link p-0 text-white">Iniciar Sesión</a></li>
                        <li class="nav-item mb-2"><a href="https://ormet.boyaca.gov.co/" class="nav-link p-0 text-white" target="_blank">ORMET Boyacá</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>