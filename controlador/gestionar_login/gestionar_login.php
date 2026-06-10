<?php
session_start();
include("../../modelo/conexion.php");

// 1. Asignación de variables desde el formulario POST
$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];
$rol = $_POST['rolsistema'];

// 2. Consulta a la base de datos (Verificando credenciales y rol)
$sql = "SELECT * FROM Usuarios 
        WHERE CorreoIngreso = '$correo' AND ContrasenaIngreso = '$contrasena' AND RolSistema = '$rol'";

$resultado = mysqli_query($conexionbd, $sql);

// 3. Validación de coincidencia de usuario
if (mysqli_num_rows($resultado) > 0) {
    $fila = mysqli_fetch_assoc($resultado);
    
    /* NUEVA VALIDACIÓN: Solo permite el acceso si el estado es 'Activo'.
       Nota: Si el nombre de la columna en tu base de datos no es 'EstadoUsuario', 
       cambia ese texto por el nombre exacto de tu campo (por ejemplo: $fila['estado']).
    */
    if ($fila['EstadoUsuario'] == 'Activo') {
        
        // Guardamos los datos en la sesión si está Activo
        $_SESSION['idUsuario'] = $fila['idUsuarios'];
        $_SESSION['Nombre'] = $fila['Nombre'];
        $_SESSION['RolSistema'] = $fila['RolSistema'];
        $_SESSION['EstadoUsuario'] = $fila['EstadoUsuario']; // Guardamos el estado en sesión por seguridad

        // 4. Estructura de Redirección por roles
        if ($fila['RolSistema'] == 'Institución Educación Superior') {
            header("Location: ../../vista/paginapSIADEM.php");
        } else {
            if ($fila['RolSistema'] == 'Empresa') {
                header("Location: ../../vista/segunrol/Empresa.php");
            } else {
                if ($fila['RolSistema'] == 'Secretaria Desarrollo Empresarial') {
                    header("Location: ../../vista/segunrol/SecreDesEmp.php");
                } else {
                    if ($fila['RolSistema'] == 'Usuario Natural') {
                        header("Location: ../../vista/segunrol/UsuarioNat.php");
                    } else {
                        if ($fila['RolSistema'] == 'Administrador') {
                            header("Location: ../../vista/paginapSIADEM.php");
                        }
                    }
                }
            }
        }
        exit();

    } else {
        // Redirección si el usuario existe pero NO está 'Activo' (Inactivo, Pendiente, etc.)
        header("Location: ../../vista/login.php?error=usuario_inactivo");
        exit();
    }

} else {
    // Manejo de error si los datos de inicio de sesión son incorrectos
    header("Location: ../../vista/login.php?error=acceso_denegado");
    exit();
}
?>