<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - SIADEM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/loginSIADEM.css">
</head>
<body class="bg-siadem-gradient">

    <div class="position-absolute top-0 start-0 p-3 p-md-4">
        <a href="../" class="btn-volver-app shadow-sm">
            <i class="bi bi-arrow-left-short"></i> Página Principal
        </a>
    </div>

    <div class="container d-flex flex-column align-items-center justify-content-center min-vh-100">
        <div class="text-center mt-2 project-symbol-container">
            <img src="../assets/img/LogoSiadem.png" alt="" class="logosiadem rounded"  width="80" height="60">
        </div>
        <div class="mt-2 col-11 col-sm-9 col-md-6 col-lg-4 col-xl-4">
            <div class="card modern-login-card shadow-lg border-0">
                <div class="card-body p-4 p-md-3 px-md-4">
                    
                    <form action="../controlador/gestionar_login/gestionar_login.php" method="post">

                        <div class="row g-2 mb-3 align-items-center text-center">
                            <div class="col-6"><img src="../assets/img/mineducacion.png" class="mt-1" width="70" height="50" ></div>
                            <div class="col-6"><img src="../assets/img/mintrabajo.png" class= "mt-0" width="60" height="50"></div>
                        </div>

                        <div class="text-center mb-4">
                            <img class="mb-2" src="../assets/img/login.gif" alt="SIADEM" width="48">
                            <h1 class="title-fjalla m-0">Iniciar Sesión</h1>
                        </div>

                        <div class="mb-3">
                            <label class="form-label label-modern">Rol del Usuario</label>
                            <select name="rolsistema" class="form-select input-modern" required>
                                <option value="" disabled selected>Seleccione...</option>
                                <option value="Institución Educación Superior" class="option-blue">Institución De Educación Superior</option>
                                <option value="Empresa" class="option-blue">Empresa</option>
                                <option value="Secretaria Desarrollo Empresarial" class="option-blue">Secretaria De Desarrollo Empresarial</option>
                                <option value="Usuario Natural" class="option-blue">Usuario Natural</option>
                                <option value="Administrador" class="option-yellow">Administrador</option>
                            </select> 
                        </div>

                        <div class="mb-3">
                            <label class="form-label label-modern">Correo electrónico</label>
                            <input type="email" name="correo" class="form-control input-modern" placeholder="correo@ejemplo.com" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label label-modern">Contraseña</label>
                            <input type="password" name="contrasena" class="form-control input-modern" placeholder="Contraseña..." required>
                        </div>

                        <div class="text-center mb-3">
                            <span class="small text-muted text-register-box">¿No tienes cuenta? 
                                <a href="registro.html" class="fw-bold link-siadem">Regístrate</a>
                            </span>
                        </div>

                        <button class="btn btn-siadem-gradient w-100 py-2.5 fw-semibold" type="submit">Ingresar</button>

                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>