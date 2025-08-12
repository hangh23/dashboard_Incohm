<?php

//Comentarios en una sola linea
/* Comentarios
en varias
lineas
*/

$user="root";//Usuario de la abse de datos
$pass="";//Contrase;a de la base de datos
$server="localhost";//Servidor de la BD
$db = "incohm";//Nombre del la BD


$conexion = mysqli_connect($server,$user,$pass,$db);
mysqli_query($conexion,"SET CHARACTER SET utf8");


?>