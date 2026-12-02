
<?php
// login.php - Inicio de sesión
require "includes/conexion.php";
session_start();

if (isset($_SESSION["usuario_id"])) {
    header("Location: panel.php");
    exit;
}

$errores = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"] ?? "");
    $clave = $_POST["password"] ?? "";

    if ($usuario === "") {
        $errores[] = "Escribe tu usuario.";
    } elseif (strlen($usuario) > 50) {
        $errores[] = "El usuario no puede tener más de 50 caracteres.";
    }

    if ($clave === "") {
        $errores[] = "Escribe tu contraseña.";
    }

    if (empty($errores)) {

        $sql = "SELECT id, nombre, usuario, password
                FROM usuarios
                WHERE usuario = ?";

        $sentencia = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($sentencia, "s", $usuario);
        mysqli_stmt_execute($sentencia);
        $resultado = mysqli_stmt_get_result($sentencia);
        $fila = mysqli_fetch_assoc($resultado);
        mysqli_stmt_close($sentencia);

        if ($fila !== null && password_verify($clave, $fila["password"])) {

            session_regenerate_id(true);

            $_SESSION["usuario_id"] = (int) $fila["id"];
            $_SESSION["usuario"] = $fila["usuario"];
            $_SESSION["nombre"] = $fila["nombre"];

            header("Location: panel.php");
            exit;
        }

        $errores[] = "Usuario o contraseña incorrectos.";
    }
}

require "includes/header.php";
?>

<style>

/* FONDO GENERAL */
.login-contenedor {
    background: #f5f8f3;
    min-height: 75vh;
    padding: 65px 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* TARJETA PRINCIPAL */
.login-card {
    width: 100%;
    max-width: 950px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(0, 65, 35, 0.12);
    border: 1px solid #e6eee6;
}

/* PANEL IZQUIERDO */
.login-imagen {
    background:
        linear-gradient(
            180deg,
            rgba(0, 55, 31, 0.35),
            rgba(0, 55, 31, 0.88)
        ),
        url('img/Reforestación y programación verde.png')
        center/cover no-repeat;

    display: flex;
    align-items: flex-end;
    min-height: 510px;
    padding: 40px;
}

.login-imagen-contenido {
    color: white;
}

.login-etiqueta {
    display: inline-block;
    background: rgba(255,255,255,0.18);
    padding: 8px 15px;
    border-radius: 30px;
    font-size: 0.78rem;
    letter-spacing: 1px;
    margin-bottom: 18px;
}

.login-imagen h2 {
    font-size: 2.3rem;
    font-weight: 800;
    margin-bottom: 15px;
}

.login-imagen p {
    color: #edf5ed;
    line-height: 1.8;
    margin-bottom: 0;
}

/* PANEL DEL FORMULARIO */
.login-formulario {
    padding: 55px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-icono {
    width: 65px;
    height: 65px;
    background:
    url('img/Reforestación_ Naturaleza y Código.png')
    center/cover no-repeat;;
    color: #00522f;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    margin-bottom: 22px;
}

.login-formulario h1 {
    color: #00522f;
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 8px;
}

.login-descripcion {
    color: #829087;
    margin-bottom: 30px;
    font-size: 0.95rem;
}

/* CAMPOS */
.login-formulario .form-label {
    color: #315440;
    font-weight: 700;
    font-size: 0.9rem;
    margin-bottom: 9px;
}

.login-formulario .form-control {
    border: 1px solid #dce8dd;
    background: #f8faf7;
    border-radius: 10px;
    padding: 13px 15px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.login-formulario .form-control:focus {
    background: white;
    border-color: #75ad54;
    box-shadow: 0 0 0 4px rgba(117, 173, 84, 0.13);
}

/* BOTÓN */
.btn-login {
    width: 100%;
    background: #00522f;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 700;
    margin-top: 10px;
    transition: all 0.3s ease;
}

.btn-login:hover {
    background: #087443;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(0, 82, 47, 0.2);
}

/* REGISTRO */
.login-registro {
    text-align: center;
    color: #829087;
    font-size: 0.9rem;
    margin-top: 25px;
}

.login-registro a {
    color: #087443;
    font-weight: 700;
    text-decoration: none;
}

.login-registro a:hover {
    color: #00522f;
    text-decoration: underline;
}

/* ERRORES */
.login-error {
    background: #fff5d6;
    color: #00522f;
    border: 1px solid #f0df9e;
    border-radius: 10px;
    padding: 13px 18px;
    font-size: 0.9rem;
}

/* RESPONSIVE */
@media (max-width: 767px) {

    .login-contenedor {
        padding: 35px 12px;
    }

    .login-card {
        grid-template-columns: 1fr;
        max-width: 480px;
    }

    .login-imagen {
        min-height: 220px;
        padding: 25px;
    }

    .login-imagen h2 {
        font-size: 1.8rem;
    }

    .login-imagen p {
        font-size: 0.9rem;
    }

    .login-formulario {
        padding: 35px 25px;
    }

    .login-formulario h1 {
        font-size: 1.8rem;
    }
}

</style>


<div class="login-contenedor">

    <div class="login-card">

        <!-- PANEL VISUAL -->
        <div class="login-imagen">

            <div class="login-imagen-contenido">

                <span class="login-etiqueta">
                    NATURALEZA Y BIODIVERSIDAD
                </span>

                <h2>
                    Bienvenido a nuestro espacio natural
                </h2>

                <p>
                    Descubre, conoce y explora la diversidad
                    de árboles y especies que forman parte
                    de nuestros ecosistemas.
                </p>

            </div>

        </div>


        <!-- FORMULARIO -->
        <div class="login-formulario">

            <div class="login-icono">
                <i class="bi bi-person-circle"></i>
            </div>

            <h1>Iniciar sesión</h1>

            <p class="login-descripcion">
                Ingresa tus datos para acceder a tu cuenta.
            </p>


            <!-- MENSAJES DE ERROR -->
            <?php if (!empty($errores)) { ?>

                <div class="login-error mb-4">

                    <ul class="mb-0 ps-3">

                        <?php foreach ($errores as $error) { ?>

                            <li>
                                <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
                            </li>

                        <?php } ?>

                    </ul>

                </div>

            <?php } ?>


            <form method="post" action="login.php">

                <div class="mb-4">

                    <label for="usuario" class="form-label">
                        Nombre de usuario
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="usuario"
                        name="usuario"
                        maxlength="50"
                        autocomplete="username"
                        placeholder="Escribe tu usuario"
                        required
                        value="<?php echo htmlspecialchars($_POST["usuario"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                    >

                </div>


                <div class="mb-4">

                    <label for="password" class="form-label">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Escribe tu contraseña"
                        required
                    >

                </div>


                <button type="submit" class="btn btn-login">
                    Entrar a mi cuenta
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>


            <div class="login-registro">

                ¿Todavía no tienes una cuenta?

                <br>

                <a href="registro.php">
                    Regístrate aquí
                    <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>

        </div>

    </div>

</div>


<?php require "includes/footer.php"; ?>
