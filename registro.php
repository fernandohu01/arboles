<?php
// registro.php - Alta de usuarios en la tabla `usuarios` de arboles.sql.
// Procesamos el formulario antes del header para mantener el mismo estilo que las demás páginas.

require "includes/conexion.php";

$errores = array();
$registro_correcto = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Columnas de la tabla: nombre varchar(100), usuario varchar(50), password varchar(255)
    $nombre   = trim($_POST["nombre"] ?? "");
    $usuario  = trim($_POST["usuario"] ?? "");
    $clave    = $_POST["password"] ?? "";
    $repetir  = $_POST["confirmar_password"] ?? "";

    // Validación de los datos
    if ($nombre === "") {
        $errores[] = "Escribe tu nombre.";
    } elseif (strlen($nombre) > 100) {
        $errores[] = "El nombre no puede tener más de 100 caracteres.";
    }

    if ($usuario === "") {
        $errores[] = "Escribe un usuario.";
    } elseif (strlen($usuario) > 50) {
        $errores[] = "El usuario no puede tener más de 50 caracteres.";
    } elseif (!preg_match('/^[A-Za-z0-9_.-]+$/', $usuario)) {
        $errores[] = "El usuario solo puede tener letras, números, punto, guion y guion bajo.";
    }

    if ($clave === "") {
        $errores[] = "Escribe una contraseña.";
    } elseif (strlen($clave) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres.";
    } elseif ($clave !== $repetir) {
        $errores[] = "Las contraseñas no coinciden.";
    }

    // usuario es UNIQUE en la tabla, comprobamos que no esté ocupado
    if (empty($errores)) {
        $sql = "SELECT id FROM usuarios WHERE usuario = ?";
        $sentencia = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($sentencia, "s", $usuario);
        mysqli_stmt_execute($sentencia);
        $resultado = mysqli_stmt_get_result($sentencia);
        $existente = mysqli_fetch_assoc($resultado);
        mysqli_stmt_close($sentencia);

        if ($existente !== null) {
            $errores[] = "Ese usuario ya está registrado. Elige otro.";
        }
    }

    // Insertamos: id es AUTO_INCREMENT y fecha_registro ya tiene valor por defecto
    if (empty($errores)) {
        $hash = password_hash($clave, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nombre, usuario, password) VALUES (?, ?, ?)";
        $sentencia = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($sentencia, "sss", $nombre, $usuario, $hash);

        if (mysqli_stmt_execute($sentencia)) {
            $registro_correcto = true;
        } else {
            $errores[] = "Error al guardar el usuario: " . mysqli_stmt_error($sentencia);
        }

        mysqli_stmt_close($sentencia);
    }
}

require "includes/header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

        <h1 class="text-center mb-4" style="color: rgb(0, 82, 47);">Crear cuenta</h1>

        <?php if ($registro_correcto) { ?>
            <div class="alert text-center" style="background-color: rgb(227, 240, 232); color: rgb(0, 82, 47); border: 2px solid rgb(0, 82, 47);">
                <strong>¡Usuario registrado correctamente!</strong>
                <p class="mb-2">Ya puedes iniciar sesión con tu usuario y contraseña.</p>
                <a class="btn btn-sm" style="background-color: rgb(0, 82, 47); color: rgb(227, 240, 232);"
                   href="login.php">Ir a iniciar sesión</a>
            </div>
        <?php } else { ?>

            <?php if (!empty($errores)) { ?>
                <div class="alert" style="background-color: rgb(250, 198, 1); color: rgb(0, 82, 47);">
                    <ul class="mb-0">
                        <?php foreach ($errores as $error) { ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <div class="card border-0 shadow-sm" style="background-color: rgb(227, 240, 232);">
                <div class="card-body p-4">
                    <form method="post" action="registro.php">

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                   maxlength="100" autocomplete="name" required
                                   value="<?php echo htmlspecialchars($_POST["nombre"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="usuario" class="form-label">Usuario *</label>
                            <input type="text" class="form-control" id="usuario" name="usuario"
                                   maxlength="50" autocomplete="username" required
                                   value="<?php echo htmlspecialchars($_POST["usuario"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
                            <div class="form-text">Máximo 50 caracteres. Solo letras, números, punto, guion y guion bajo.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña *</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   autocomplete="new-password" minlength="8" required>
                            <div class="form-text">Al menos 8 caracteres. Se guardará como hash.</div>
                        </div>

                        <div class="mb-4">
                            <label for="confirmar_password" class="form-label">Confirmar contraseña *</label>
                            <input type="password" class="form-control" id="confirmar_password" name="confirmar_password"
                                   autocomplete="new-password" minlength="8" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn"
                                    style="background-color: rgb(0, 82, 47); color: rgb(227, 240, 232);">
                                Crear cuenta
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <p class="text-center mt-3">
                <a href="login.php" style="color: rgb(0, 82, 47);">¿Ya tienes cuenta? Inicia sesión</a>
            </p>

        <?php } ?>

    </div>
</div>

<?php require "includes/footer.php"; ?>
