<?php
// Plantilla de conexion.php. El archivo real NO se sube a GitHub (está en .gitignore).
// Cópiala como conexion.php y pon tus datos de MySQL:
//   local:     tu usuario y contraseña de MySQL, base estetica_lu
//   DomCloud:  la receta la llena sola con $USERNAME, la contraseña y $DATABASE
try {
    $conexion = new mysqli("localhost", "TU_USUARIO", "TU_CONTRASENA", "estetica_lu");
} catch (mysqli_sql_exception $e) {
    die("Error de conexión");   // nunca mostrar el mensaje real: puede revelar usuario o servidor
}
$conexion->set_charset("utf8mb4");
