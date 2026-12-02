<?php
// eliminar.php - Borra un árbol y su imagen física.
// Solo acepta peticiones POST con el campo "id" (clave primaria).

require "includes/conexion.php";
session_start();

// Rechazar cualquier método que no sea POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("Método no permitido. Esta página solo acepta POST.");
}

// El id debe ser un entero positivo
$id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;

if ($id <= 0) {
    http_response_code(400);
    die("ID no válido.");
}

// 1) Consultamos el nombre de la imagen guardado en MySQL
$sql = "SELECT fotografia FROM arboles WHERE id = ?";
$sentencia = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($sentencia, "i", $id);
mysqli_stmt_execute($sentencia);
$resultado = mysqli_stmt_get_result($sentencia);
$fila = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($sentencia);

// Si el registro ya no existe, no hay nada que hacer
if ($fila === null) {
    $_SESSION["aviso"] = "El registro ya no existía.";
    header("Location: panel.php");
    exit;
}

// 2) Eliminamos el registro con consulta preparada
$sql = "DELETE FROM arboles WHERE id = ?";
$sentencia = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($sentencia, "i", $id);
$eliminado = mysqli_stmt_execute($sentencia);

if (!$eliminado) {
    $error = mysqli_stmt_error($sentencia);
    mysqli_stmt_close($sentencia);
    die("Error al eliminar el registro: " . $error);
}
mysqli_stmt_close($sentencia);

// 3) Si existía imagen, borramos el archivo físico de img/
$nombre_imagen = $fila["fotografia"] ?? "";

if ($nombre_imagen !== "") {
    // basename evita rutas raras que pudiera contener el valor de la BD
    $ruta_imagen = __DIR__ . "/img/" . basename($nombre_imagen);

    if (file_exists($ruta_imagen)) {
        unlink($ruta_imagen);
    }
}

// 4) Volvemos al panel con el aviso
$_SESSION["aviso"] = "Registro eliminado correctamente.";
header("Location: panel.php");
exit;
