<?php
session_start();
// Asegúrate de que la ruta a tu archivo de conexión es correcta
include('conexion/conex.php');

// --- Autenticación por Cookie (Autologin) ---
// Verifica si el usuario no está ya en sesión y si existe una cookie de "recordar"
if (!isset($_SESSION['Usuario']) && isset($_COOKIE['usuario_recordado']) && isset($_COOKIE['privilegio_recordado'])) {
    // Asigna los valores de las cookies a las variables de sesión
    $_SESSION['Usuario'] = $_COOKIE['usuario_recordado'];
    $_SESSION['Privilegio'] = $_COOKIE['privilegio_recordado'];

    // Redirige al usuario según su privilegio
    if ($_SESSION['Privilegio'] == "Administrador") {
        header("Location: Dashboard_Cliente/index.php");
        exit(); // Siempre usa exit() después de un header() para evitar que el script siga ejecutándose
    } elseif ($_SESSION['Privilegio'] == "Practicante") {
        header("Location: Dashboard_Credito/index.php");
        exit();
    }
}

// --- Procesamiento del formulario de Login tradicional ---
// Verifica si el formulario de login ha sido enviado
if (isset($_POST['login_user'])) {
    // Obtiene y sanitiza las entradas del usuario para evitar XSS (Cross-Site Scripting)
    $Usuario = htmlspecialchars($_POST['Usuario']);
    $pass = $_POST['pass']; // La contraseña no se sanitiza con htmlspecialchars aquí porque se usará para verificación

    // Prepara la consulta SQL para evitar inyección SQL
    // '?' es un marcador de posición para los valores que se enlazarán
    $sql = "SELECT Usuario, password, privilegio, estado FROM usuarios WHERE Usuario = ?";
    
    // Prepara la sentencia
    if ($stmt = $conexion->prepare($sql)) {
        // Enlaza el parámetro 's' indica que es un string (cadena de texto)
        $stmt->bind_param("s", $Usuario);

        // Ejecuta la sentencia preparada
        $stmt->execute();

        // Obtiene el resultado de la consulta
        $resultado = $stmt->get_result();

        // Verifica si se encontró un usuario con ese nombre
        if ($resultado && $resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();

            // Obtiene la contraseña encriptada de la base de datos
            $pass_bd = $row['password'];
            $privilegio = $row['privilegio'];
            $estado = $row['estado'];

            // --- VERIFICACIÓN DE CONTRASEÑA SEGURA ---
            // Usa password_verify() para comparar la contraseña ingresada con el hash almacenado
            if (password_verify($pass, $pass_bd) && $estado == "Activo") {
                // Si la contraseña es correcta y la cuenta está activa, inicia la sesión
                $_SESSION['Usuario'] = $row['Usuario']; // Usa el nombre de usuario de la BD
                $_SESSION['Privilegio'] = $privilegio;

                // Si el usuario marcó "quedarse logueado"
                if (isset($_POST['recordar'])) {
                    // Establece cookies para recordar al usuario durante 7 días (86400 segundos * 7 días)
                    // El path '/' asegura que la cookie esté disponible en todo el dominio
                    setcookie('usuario_recordado', $row['Usuario'], time() + (86400 * 7), "/");
                    setcookie('privilegio_recordado', $privilegio, time() + (86400 * 7), "/");
                }

                // Mensaje de bienvenida (considera usar un modal o mensaje en la UI en lugar de alert())
                echo "<script>alert('Bienvenido al sistema');</script>";

                // Redirige según el privilegio
                if ($privilegio == "Administrador") {
                    header("Location: Dashboard_Cliente/index.php");
                    exit();
                } elseif ($privilegio == "Practicante") {
                    header("Location: Dashboard_Credito/index.php");
                    exit();
                }
            } else {
                // Mensaje para credenciales incorrectas o cuenta inactiva
                echo "<script>alert('Credenciales incorrectas o cuenta inactiva');</script>";
            }
        } else {
            // Mensaje si el usuario no se encuentra en la base de datos
            echo "<script>alert('Usuario no encontrado');</script>";
        }
        // Cierra la sentencia preparada
        $stmt->close();
    } else {
        // Error al preparar la consulta
        echo "<script>alert('Error interno al preparar la consulta. Por favor, intente de nuevo.');</script>";
        // Opcional: Loggear el error para depuración: error_log("Error al preparar la consulta: " . $conexion->error);
    }
    // Cierra la conexión a la base de datos
    $conexion->close();
}
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="favicon.ico">
    <title>INCOHM</title>
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="css/simplebar.css">
    <!-- Fonts CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="css/feather.css">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="css/daterangepicker.css">
    <!-- App CSS -->
    <link rel="stylesheet" href="css/app-light.css" id="lightTheme" disabled>
    <link rel="stylesheet" href="css/app-dark.css" id="darkTheme">
  </head>
  <body class="dark ">
    <div class="wrapper vh-100">
      <div class="row align-items-center h-100">
        <form class="col-lg-3 col-md-4 col-10 mx-auto text-center" method="post" name="login_user" action="login.php" >
          <a class="navbar-brand mx-auto mt-2 flex-fill text-center" >
            <svg version="1.1" id="logo" class="navbar-brand-img brand-md" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
             
            </svg>
          </a>
			<img src="Iconos/Logo.png" width="185" height="150" alt=""/> 
<h1 class="h6 mb-3">Acesso</h1>
          <div class="form-group">
            <label for="inputUser" class="sr-only">Usuario</label>
            <input type="text" name="Usuario" class="form-control form-control-lg" placeholder="Usuario" required="" autofocus="">
          </div>
          <div class="form-group">
            <label for="inputPassword" class="sr-only">Contraseña</label>
            <input type="password" name="pass" class="form-control form-control-lg" placeholder="Contraseña" required="">
          </div>
          <div class="checkbox mb-3">
  <label>
    <input type="checkbox" name="recordar" value="1"> Quedarse logueado
  </label>
</div>
			<div class="text-center">
                                        <a class="small" href="Dashboard_Cliente/usuarios/reg_usuario.php">crear una cuenta!</a>
                                    </div>
          <button class="btn btn-lg btn-primary btn-block" name="login_user" type="submit">Acceso</button>
          <p class="mt-5 mb-3 text-muted">Λᶀ INCOHM 2025</p>
        </form>
      </div>
    </div>
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/moment.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/simplebar.min.js"></script>
    <script src='js/daterangepicker.js'></script>
    <script src='js/jquery.stickOnScroll.js'></script>
    <script src="js/tinycolor-min.js"></script>
    <script src="js/config.js"></script>
    <script src="js/apps.js"></script>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-56159088-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];

      function gtag()
      {
        dataLayer.push(arguments);
      }
      gtag('js', new Date());
      gtag('config', 'UA-56159088-1');
    </script>
  </body>
</html>
</body>
</html>