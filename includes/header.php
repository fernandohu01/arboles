<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo_pagina ?? "Catálogo de Árboles", ENT_QUOTES, "UTF-8"); ?></title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/Reforestación_ Naturaleza y Código.png">
</head>
<body>

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <!-- AQUÍ SE PONE EL LOGO -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="img/Reforestación_ Naturaleza y Código.png" alt="Logo Catálogo de Árboles" width="35" height="35" class="d-inline-block align-text-top me-2">
            Catálogo de Árboles
        </a>

        <!-- Botón que muestra el menú en pantallas pequeñas -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Mostrar menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link<?php echo basename($_SERVER["PHP_SELF"]) === "index.php" ? " active" : ""; ?>" href="index.php"<?php echo basename($_SERVER["PHP_SELF"]) === "index.php" ? " aria-current=\"page\"" : ""; ?>>Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo basename($_SERVER["PHP_SELF"]) === "lombrices.php" ? " active" : ""; ?>" href="lombrices.php"<?php echo basename($_SERVER["PHP_SELF"]) === "lombrices.php" ? " aria-current=\"page\"" : ""; ?>>Lombrices</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo basename($_SERVER["PHP_SELF"]) === "acerca.php" ? " active" : ""; ?>" href="acerca.php"<?php echo basename($_SERVER["PHP_SELF"]) === "acerca.php" ? " aria-current=\"page\"" : ""; ?>>Acerca de</a>
                </li>
            </ul>

            <!-- Botón de sesión -->
            <?php if (isset($_SESSION["usuario_id"])) { ?>
                <a class="btn btn-outline-light" href="logout.php">Cerrar sesión</a>
            <?php } else { ?>
                <a class="btn btn-outline-light" href="login.php">Iniciar sesión</a>
            <?php } ?>
        </div>

    </div>
</nav>

<main class="container py-4">
