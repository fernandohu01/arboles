<?php
// crear.php - Formulario para agregar un árbol a la tabla `arboles`.
// Antes de mostrar el HTML se procesa el formulario, para poder redirigir con header().

require "includes/conexion.php";
session_start();

// Devuelve el valor enviado en el formulario, ya limpio de espacios
function valor($campo)
{
    return trim($_POST[$campo] ?? "");
}

// Escribe un valor dentro de un input sin permitir HTML (para volver a mostrarlo si hay error)
function valor_formulario($campo)
{
    echo htmlspecialchars($_POST[$campo] ?? "", ENT_QUOTES, "UTF-8");
}

$errores = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Los campos varchar(...) y text se reciben como texto
    $nombre_comun           = valor("nombre_comun");
    $nombre_cientifico      = valor("nombre_cientifico");
    $familia                = valor("familia");
    $origen                 = valor("origen");
    $altura_maxima          = valor("altura_maxima");
    $diametro_copa          = valor("diametro_copa");
    $velocidad_crecimiento  = valor("velocidad_crecimiento");
    $longevidad             = valor("longevidad");
    $tipo_suelo             = valor("tipo_suelo");
    $clima                  = valor("clima");
    $temperatura            = valor("temperatura");
    $precipitacion          = valor("precipitacion");
    $descripcion            = valor("descripcion");
    $usos                   = valor("usos");
    $cuidados               = valor("cuidados");
    $beneficios_ambientales = valor("beneficios_ambientales");
    $fotografia             = ""; // Se llena con el nombre del archivo subido

    // Los dos campos NOT NULL de la tabla son obligatorios
    if ($nombre_comun === "") {
        $errores[] = "Escribe el nombre común del árbol.";
    }
    if ($nombre_cientifico === "") {
        $errores[] = "Escribe el nombre científico del árbol.";
    }

    // Validación de la imagen: solo JPEG, PNG o WebP y máximo 2 MB
    $ruta_imagen = "";
    $archivo = $_FILES["fotografia"] ?? null;

    if ($archivo === null || $archivo["error"] === UPLOAD_ERR_NO_FILE) {
        $errores[] = "Selecciona una imagen para el árbol.";
    } elseif ($archivo["error"] !== UPLOAD_ERR_OK) {
        $errores[] = "Hubo un problema al subir la imagen.";
    } elseif ($archivo["size"] > 2 * 1024 * 1024) {
        $errores[] = "La imagen no puede pesar más de 2 MB.";
    } else {
        // getimagesize lee el tipo real del archivo, no solo su extensión
        $info = getimagesize($archivo["tmp_name"]);
        $tipos_permitidos = array(
            "image/jpeg" => "jpg",
            "image/png"  => "png",
            "image/webp" => "webp"
        );

        $mime = ($info !== false) ? ($info["mime"] ?? "") : "";

        if (!isset($tipos_permitidos[$mime])) {
            $errores[] = "La imagen debe ser JPEG, PNG o WebP.";
        } else {
            // Guardamos solo el nombre del archivo en la base de datos
            $fotografia = uniqid("arbol_") . "." . $tipos_permitidos[$mime];
            $carpeta_img = __DIR__ . "/img";

            if (!is_dir($carpeta_img)) {
                mkdir($carpeta_img, 0755, true);
            }

            $ruta_imagen = $carpeta_img . "/" . $fotografia;

            if (!move_uploaded_file($archivo["tmp_name"], $ruta_imagen)) {
                $errores[] = "No se pudo guardar la imagen en la carpeta img/.";
                $fotografia = "";
            }
        }
    }

    // Si no hay errores, insertamos con consulta preparada (el id es AUTO_INCREMENT)
    if (empty($errores)) {
        $sql = "INSERT INTO arboles
                (nombre_comun, nombre_cientifico, familia, origen, altura_maxima,
                 diametro_copa, velocidad_crecimiento, longevidad, tipo_suelo, clima,
                 temperatura, precipitacion, descripcion, usos, cuidados,
                 beneficios_ambientales, fotografia)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $sentencia = mysqli_prepare($conexion, $sql);

        if ($sentencia) {
            // Los 17 campos son varchar o text, por eso todos son "s" (string)
            mysqli_stmt_bind_param(
                $sentencia,
                "sssssssssssssssss",
                $nombre_comun,
                $nombre_cientifico,
                $familia,
                $origen,
                $altura_maxima,
                $diametro_copa,
                $velocidad_crecimiento,
                $longevidad,
                $tipo_suelo,
                $clima,
                $temperatura,
                $precipitacion,
                $descripcion,
                $usos,
                $cuidados,
                $beneficios_ambientales,
                $fotografia
            );

            if (mysqli_stmt_execute($sentencia)) {
                mysqli_stmt_close($sentencia);
                $_SESSION["aviso"] = "Registro creado correctamente.";
                header("Location: panel.php");
                exit;
            }

            // Si falla la base de datos, borramos la imagen que ya se había copiado
            $errores[] = "Error al guardar en la base de datos: " . mysqli_stmt_error($sentencia);
            mysqli_stmt_close($sentencia);
            if ($ruta_imagen !== "" && file_exists($ruta_imagen)) {
                unlink($ruta_imagen);
            }
        } else {
            $errores[] = "Error al preparar la consulta: " . mysqli_error($conexion);
            if ($ruta_imagen !== "" && file_exists($ruta_imagen)) {
                unlink($ruta_imagen);
            }
        }
    }
}

require "includes/header.php";
?>

<h1 class="text-center mb-4" style="color: rgb(0, 82, 47);">Agregar un árbol</h1>

<?php if (!empty($errores)) { ?>
    <div class="alert" style="background-color: rgb(250, 198, 1); color: rgb(0, 82, 47);">
        <ul class="mb-0">
            <?php foreach ($errores as $error) { ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<!-- enctype="multipart/form-data" es necesario para poder subir la imagen -->
<form method="post" action="crear.php" enctype="multipart/form-data" class="row g-3">

    <!-- Bloque 1: identificación -->
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background-color: rgb(227, 240, 232);">
            <div class="card-body">
                <h5 class="card-title mb-3 pb-2" style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                    Identificación
                </h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre_comun" class="form-label">Nombre común *</label>
                        <input type="text" class="form-control" id="nombre_comun" name="nombre_comun"
                               maxlength="100" required value="<?php valor_formulario("nombre_comun"); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="nombre_cientifico" class="form-label">Nombre científico *</label>
                        <input type="text" class="form-control" id="nombre_cientifico" name="nombre_cientifico"
                               maxlength="150" required value="<?php valor_formulario("nombre_cientifico"); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="familia" class="form-label">Familia</label>
                        <input type="text" class="form-control" id="familia" name="familia"
                               maxlength="100" value="<?php valor_formulario("familia"); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="origen" class="form-label">Origen</label>
                        <input type="text" class="form-control" id="origen" name="origen"
                               maxlength="100" value="<?php valor_formulario("origen"); ?>">
                    </div>
                    <div class="col-12">
                        <label for="fotografia" class="form-label">Fotografía *</label>
                        <input type="file" class="form-control" id="fotografia" name="fotografia"
                               accept="image/jpeg, image/png, image/webp" required>
                        <div class="form-text">JPEG, PNG o WebP · máximo 2 MB</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bloque 2: tamaño y crecimiento (varchar de 50, 50, 30 y 100) -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3 pb-2" style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                    Tamaño y crecimiento
                </h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="altura_maxima" class="form-label">Altura máxima</label>
                        <input type="text" class="form-control" id="altura_maxima" name="altura_maxima"
                               maxlength="50" value="<?php valor_formulario("altura_maxima"); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="diametro_copa" class="form-label">Diámetro de copa</label>
                        <input type="text" class="form-control" id="diametro_copa" name="diametro_copa"
                               maxlength="50" value="<?php valor_formulario("diametro_copa"); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="velocidad_crecimiento" class="form-label">Velocidad de crecimiento</label>
                        <input type="text" class="form-control" id="velocidad_crecimiento" name="velocidad_crecimiento"
                               maxlength="30" value="<?php valor_formulario("velocidad_crecimiento"); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="longevidad" class="form-label">Longevidad</label>
                        <input type="text" class="form-control" id="longevidad" name="longevidad"
                               maxlength="100" value="<?php valor_formulario("longevidad"); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bloque 3: suelo y clima (tipo_suelo es text, los demás varchar) -->
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background-color: rgb(227, 240, 232);">
            <div class="card-body">
                <h5 class="card-title mb-3 pb-2" style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                    Suelo y clima
                </h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="tipo_suelo" class="form-label">Tipo de suelo</label>
                        <textarea class="form-control" id="tipo_suelo" name="tipo_suelo" rows="2"><?php valor_formulario("tipo_suelo"); ?></textarea>
                    </div>
                    <div class="col-md-4">
                        <label for="clima" class="form-label">Clima</label>
                        <input type="text" class="form-control" id="clima" name="clima"
                               maxlength="100" value="<?php valor_formulario("clima"); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="temperatura" class="form-label">Temperatura</label>
                        <input type="text" class="form-control" id="temperatura" name="temperatura"
                               maxlength="50" value="<?php valor_formulario("temperatura"); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="precipitacion" class="form-label">Precipitación</label>
                        <input type="text" class="form-control" id="precipitacion" name="precipitacion"
                               maxlength="50" value="<?php valor_formulario("precipitacion"); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bloque 4: los cuatro campos text se muestran como textarea -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3 pb-2" style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                    Descripción y usos
                </h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?php valor_formulario("descripcion"); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="usos" class="form-label">Usos</label>
                        <textarea class="form-control" id="usos" name="usos" rows="3"><?php valor_formulario("usos"); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="cuidados" class="form-label">Cuidados</label>
                        <textarea class="form-control" id="cuidados" name="cuidados" rows="3"><?php valor_formulario("cuidados"); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label for="beneficios_ambientales" class="form-label">Beneficios ambientales</label>
                        <textarea class="form-control" id="beneficios_ambientales" name="beneficios_ambientales" rows="3"><?php valor_formulario("beneficios_ambientales"); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn" style="background-color: rgb(0, 82, 47); color: rgb(227, 240, 232);">
            Guardar árbol
        </button>
        <a class="btn btn-outline-dark" style="color: rgb(0, 82, 47); border-color: rgb(0, 82, 47);"
           href="index.php">Cancelar</a>
    </div>

</form>

<?php require "includes/footer.php"; ?>
