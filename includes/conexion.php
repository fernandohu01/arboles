<?php
// coenxion.php
// Conexión a la base de datos del catálogo de árboles.
// Se usa estilo procedural (sin clases ni objetos) para que sea fácil de leer y copiar.

// Datos del servidor MariaDB (tomados del archivo arboles.sql)
$servidor = "localhost";
$usuario = "root";
$clave = "1234";                    // Contraseña vacía: valor habitual en XAMPP/WAMP
$base_de_datos = "arboles"; // Nombre de la base de datos del volcado

// Conectar: mysqli_connect devuelve la conexión y la guardamos en $conexion
$conexion = mysqli_connect($servidor, $usuario, $clave, $base_de_datos);

// Si hay un error, lo mostramos y detenemos el script
if (mysqli_connect_errno()) {
    die("Error al conectar con MariaDB: " . mysqli_connect_error());
}

// Configurar utf8mb4 para acentos, ñ y cualquier carácter especial
mysqli_set_charset($conexion, "utf8mb4");

// Usar la misma colación que tienen las tablas en arboles.sql
mysqli_query($conexion, "SET collation_connection = 'utf8mb4_uca1400_ai_ci'");

// En las demás páginas solo hay que escribir: require "coenxion.php";
?>
