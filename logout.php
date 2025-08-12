<?php
session_start();
session_destroy();

// Eliminar cookies "recordarme"
setcookie('usuario_recordado', '', time() - 3600, "/");
setcookie('privilegio_recordado', '', time() - 3600, "/");

// Redirigir al login
header("Location: login.php");
exit();
