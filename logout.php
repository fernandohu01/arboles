<?php
// logout.php - Cierra la sesión del usuario y vuelve al catálogo público.

session_start();

session_unset();
session_destroy();

header("Location: index.php");
exit;
