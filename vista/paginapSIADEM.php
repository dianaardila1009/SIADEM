<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIADEM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../assets/css/paginapSIADEM.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="js/bootstrap.min.js">
</head>
<body>

    <header class="py-3 border-bottom shadow-sm">
       <header>

        <div class="container-fluid">
        <div class="row align-items-center justify-content-center">
            
            <div class="col-4 text-center">
                <img class="tam-img" src="./img/trabajologo.png">
            </div>

            <div class="col-4 text-center">
                <img class="tam-img2" src="./img/LogoSiadem.png">
            </div>

            <div class="col-4 text-center">   
                <img class="tam-img3" src="./img/educacionlogo.png">
            </div>

        </div>
    </div>
</header>

    <nav class="container mt-4 nav-icons">
        <div class="row g-3 justify-content-center">
            <div class="col-6 col-sm-3 text-center">
                <img src="./img/inicio.gif" alt="Inicio"><br>
                <a href="contact.asp" class="text-decoration-none text-dark fw-bold">Inicio</a>
            </div>
            <div class="col-6 col-sm-3 text-center">
                <img src="./img/ayuda.gif" alt="Ayuda"><br>
                <a href="default.asp" class="text-decoration-none text-dark fw-bold">Ayuda</a>
            </div>
            <div class="col-6 col-sm-3 text-center">
                <img src="./img/info.gif" alt="Info"><br>
                <a href="news.asp" class="text-decoration-none text-dark fw-bold">Información</a>
            </div>
            <div class="col-6 col-sm-3 text-center">
                <img src="img/login.gif" alt="Login" class="rounded-circle shadow-sm"><br>
                <a href="html_SIADEM/inicio_sesion.html" class="text-decoration-none text-dark fw-bold">Iniciar sesión</a>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        <div class="row align-items-center g-4 text-center text-md-start">
            <div class="col-md-3">
                <h2 class="h5 text-muted">Bienvenidos a</h2>
                <h1 class="display-4 text-primary">SIADEM</h1>
                <a href="#" class="text-decoration-none text-white">
                    <div class="masinfo mx-auto shadow">
                        <h5 class="fs-6">Conoce más Información</h5>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4 text-center">
                <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.3/dist/dotlottie-wc.js" type="module"></script>
                <dotlottie-wc src="https://lottie.host/adc074e2-7440-4604-ac78-5cb99b3df9de/szRex12iY7.lottie" 
                    style="width: 400px;height: 400px;" autoplay loop>
                </dotlottie-wc>
            </div>
            
            <div class="col-md-5 text-center">
                <h2 class="h3">Nuestros Objetivos</h2>
                <p class="lead">Nuestra plataforma busca generar la articulación entre instituciones educativas, empresas y entidades gubernamentales del departamento de Boyacá.</p>
                <img class="img-fluid rounded shadow" src="./img/estadisticas.jpg" alt="Estadísticas Boyacá">
            </div>
        </div>
    </main>

    <footer class="bg-light border-top py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-md-3 text-center text-md-start">
                    <img src="img/LogoSiadem.png" style="width: 100px;">
                    <p class="text-muted mt-2">SIADEM © 2026</p>
                </div>
                
                <div class="col-12 col-md-6 text-center">
                    <h2 class="fs-4">Contáctanos:</h2>
                    <div class="my-3">
                        <a href="https://www.facebook.com/..." target="_blank"><img class="redsocial" src="../img/Facebook_logo.png" alt="FB"></a>
                        <a href="https://www.instagram.com/..." target="_blank"><img class="redsocial" src="../img/Instagram_logo.png" alt="IG"></a>
                        <a href="https://wa.me/..." target="_blank"><img class="redsocial" src="../img/whatsapp_logo.png" alt="WA"></a>
                    </div>
                </div>
                
                <div class="col-12 col-md-3">
                    <h5 class="text-center text-md-start">Secciones</h5>
                    <ul class="nav flex-column text-center text-md-start">
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-muted">Información Relevante</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-muted">Ayuda, Comentarios</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-muted">Iniciar Sesión</a></li>
                        <li class="nav-item mb-2"><a href="https://ormet.boyaca.gov.co/" class="nav-link p-0 text-muted" target="_blank">ORMET Boyacá</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>