<?php
// editar.php - Modifica un árbol existente en la tabla `arboles`.
// Se abre con editar.php?id=1 (id = clave primaria).
// El procesamiento va antes del header para poder redirigir sin imprimir HTML.

require "includes/conexion.php";
session_start();

// Atajo para imprimir valores seguros en el HTML
function h($valor)
{
    echo htmlspecialchars($valor ?? "", ENT_QUOTES, "UTF-8");
}

// Si viene del formulario usa lo escrito; si no, usa el valor guardado en la BD
function valor_formulario($campo, $fila)
{
    $valor = isset($_POST[$campo]) ? $_POST[$campo] : ($fila[$campo] ?? "");
    echo htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}

// El id puede venir por GET (al abrir la página) o por POST (al guardar)
$id = isset($_POST["id"]) ? (int) $_POST["id"] : (int) ($_GET["id"] ?? 0);
$errores = array();

// Consulta preparada para cargar el registro por su clave primaria
$sql = "SELECT id, nombre_comun, nombre_cientifico, familia, origen,
               altura_maxima, diametro_copa, velocidad_crecimiento, longevidad,
               tipo_suelo, clima, temperatura, precipitacion,
               descripcion, usos, cuidados, beneficios_ambientales, fotografia
        FROM arboles
        WHERE id = ?";

$sentencia = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($sentencia, "i", $id);
mysqli_stmt_execute($sentencia);
$resultado = mysqli_stmt_get_result($sentencia);
$fila_actual = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($sentencia);

$no_encontrado = ($fila_actual === null);

if (!$no_encontrado && $_SERVER["REQUEST_METHOD"] === "POST") {

    // Valores actuales del formulario (varchar y text)
    $nombre_comun           = trim($_POST["nombre_comun"] ?? "");
    $nombre_cientifico      = trim($_POST["nombre_cientifico"] ?? "");
    $familia                = trim($_POST["familia"] ?? "");
    $origen                 = trim($_POST["origen"] ?? "");
    $altura_maxima          = trim($_POST["altura_maxima"] ?? "");
    $diametro_copa          = trim($_POST["diametro_copa"] ?? "");
    $velocidad_crecimiento  = trim($_POST["velocidad_crecimiento"] ?? "");
    $longevidad             = trim($_POST["longevidad"] ?? "");
    $tipo_suelo             = trim($_POST["tipo_suelo"] ?? "");
    $clima                  = trim($_POST["clima"] ?? "");
    $temperatura            = trim($_POST["temperatura"] ?? "");
    $precipitacion          = trim($_POST["precipitacion"] ?? "");
    $descripcion            = trim($_POST["descripcion"] ?? "");
    $usos                   = trim($_POST["usos"] ?? "");
    $cuidados               = trim($_POST["cuidados"] ?? "");
    $beneficios_ambientales = trim($_POST["beneficios_ambientales"] ?? "");

    // Por defecto se conserva la imagen que ya tenía el registro
    $fotografia = $fila_actual["fotografia"] ?? "";
    $nueva_imagen = false;
    $ruta_nueva = "";

    if ($nombre_comun === "") {
        $errores[] = "Escribe el nombre común del árbol.";
    }
    if ($nombre_cientifico === "") {
        $errores[] = "Escribe el nombre científico del árbol.";
    }

    // Solo se valida la imagen si el usuario seleccionó un archivo nuevo
    $archivo = $_FILES["fotografia"] ?? null;

    if ($archivo !== null && $archivo["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($archivo["error"] !== UPLOAD_ERR_OK) {
            $errores[] = "Hubo un problema al subir la imagen.";
        } elseif ($archivo["size"] > 2 * 1024 * 1024) {
            $errores[] = "La imagen no puede pesar más de 2 MB.";
        } else {
            // getimagesize comprueba el tipo real, no solo la extensión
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
                $nombre_nuevo = uniqid("arbol_") . "." . $tipos_permitidos[$mime];
                $carpeta_img = __DIR__ . "/img";

                if (!is_dir($carpeta_img)) {
                    mkdir($carpeta_img, 0755, true);
                }

                $ruta_nueva = $carpeta_img . "/" . $nombre_nuevo;

                if (move_uploaded_file($archivo["tmp_name"], $ruta_nueva)) {
                    $fotografia = $nombre_nuevo;
                    $nueva_imagen = true;
                } else {
                    $errores[] = "No se pudo guardar la imagen en la carpeta img/.";
                }
            }
        }
    }

    // Actualizamos todos los campos de la tabla (menos el id, que es la clave)
    if (empty($errores)) {
        $sql_actualizar = "UPDATE arboles SET
                nombre_comun = ?, nombre_cientifico = ?, familia = ?, origen = ?,
                altura_maxima = ?, diametro_copa = ?, velocidad_crecimiento = ?,
                longevidad = ?, tipo_suelo = ?, clima = ?, temperatura = ?,
                precipitacion = ?, descripcion = ?, usos = ?, cuidados = ?,
                beneficios_ambientales = ?, fotografia = ?
            WHERE id = ?";

        $actualizar = mysqli_prepare($conexion, $sql_actualizar);

        if ($actualizar) {
            // 17 campos de texto (s) más el id entero (i)
            mysqli_stmt_bind_param(
                $actualizar,
                "sssssssssssssssssi",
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
                $fotografia,
                $id
            );

            if (mysqli_stmt_execute($actualizar)) {
                mysqli_stmt_close($actualizar);

                // Si hay imagen nueva, borramos el archivo físico anterior
                if ($nueva_imagen && !empty($fila_actual["fotografia"])) {
                    $ruta_anterior = __DIR__ . "/img/" . $fila_actual["fotografia"];
                    if (file_exists($ruta_anterior) && $ruta_anterior !== $ruta_nueva) {
                        unlink($ruta_anterior);
                    }
                }

                $_SESSION["aviso"] = "Registro actualizado correctamente.";
                header("Location: panel.php");
                exit;
            }

            // Si falla la BD, borramos la imagen nueva para no dejar archivos sueltos
            $errores[] = "Error al actualizar: " . mysqli_stmt_error($actualizar);
            mysqli_stmt_close($actualizar);
            if ($nueva_imagen && file_exists($ruta_nueva)) {
                unlink($ruta_nueva);
            }
        } else {
            $errores[] = "Error al preparar la consulta: " . mysqli_error($conexion);
            if ($nueva_imagen && file_exists($ruta_nueva)) {
                unlink($ruta_nueva);
            }
        }
    }
}

require "includes/header.php";
?>

<?php if ($no_encontrado) { ?>
    <div class="alert" style="background-color: rgb(250, 198, 1); color: rgb(0, 82, 47);">
        No se encontró el árbol con id <?php h($id); ?>.
    </div>
    <a class="btn btn-sm" style="background-color: rgb(0, 82, 47); color: rgb(227, 240, 232);"
       href="index.php">Volver al catálogo</a>
<?php } else { ?>

<h1 class="text-center mb-2" style="color: rgb(0, 82, 47);">Editar árbol</h1>
<p class="text-center mb-4" style="color: rgb(0, 82, 47);">ID <?php h($fila_actual["id"]); ?> · <?php h($fila_actual["nombre_comun"]); ?></p>

<?php if (!empty($errores)) { ?>
    <div class="alert" style="background-color: rgb(250, 198, 1); color: rgb(0, 82, 47);">
        <ul class="mb-0">
            <?php foreach ($errores as $error) { ?>
                <li><?php h($error); ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<!-- Imagen actual guardada en la carpeta img/ -->
<div class="row mb-4">
    <div class="col-md-4">
        <?php if (!empty($fila_actual["fotografia"])) { ?>
            <img src="img/<?php h($fila_actual["fotografia"]); ?>"
                 alt="Imagen actual de <?php h($fila_actual["nombre_comun"]); ?>"
                 class="img-fluid rounded border"
                 style="max-height: 260px; object-fit: cover; background-color: rgb(250, 198, 1);">
            <p class="small text-muted mt-1 mb-0">Imagen actual: <?php h($fila_actual["fotografia"]); ?></p>
        <?php } else { ?>
            <p class="text-muted">Este árbol no tiene imagen guardada.</p>
        <?php } ?>
    </div>
</div>

<form method="post" action="editar.php?id=<?php h($id); ?>" enctype="multipart/form-data" class="row g-3">
    <input type="hidden" name="id" value="<?php h($id); ?>">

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
                               maxlength="100" required value="<?php valor_formulario("nombre_comun", $fila_actual); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="nombre_cientifico" class="form-label">Nombre científico *</label>
                        <input type="text" class="form-control" id="nombre_cientifico" name="nombre_cientifico"
                               maxlength="150" required value="<?php valor_formulario("nombre_cientifico", $fila_actual); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="familia" class="form-label">Familia</label>
                        <input type="text" class="form-control" id="familia" name="familia"
                               maxlength="100" value="<?php valor_formulario("familia", $fila_actual); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="origen" class="form-label">Origen</label>
                        <input type="text" class="form-control" id="origen" name="origen"
                               maxlength="100" value="<?php valor_formulario("origen", $fila_actual); ?>">
                    </div>
                    <div class="col-12">
                        <label for="fotografia" class="form-label">Cambiar fotografía</label>
                        <input type="file" class="form-control" id="fotografia" name="fotografia"
                               accept="image/jpeg, image/png, image/webp">
                        <div class="form-text">JPEG, PNG o WebP · máximo 2 MB. Déjalo vacío para conservar la imagen actual.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bloque 2: tamaño y crecimiento -->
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
                               maxlength="50" value="<?php valor_formulario("altura_maxima", $fila_actual); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="diametro_copa" class="form-label">Diámetro de copa</label>
                        <input type="text" class="form-control" id="diametro_copa" name="diametro_copa"
                               maxlength="50" value="<?php valor_formulario("diametro_copa", $fila_actual); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="velocidad_crecimiento" class="form-label">Velocidad de crecimiento</label>
                        <input type="text" class="form-control" id="velocidad_crecimiento" name="velocidad_crecimiento"
                               maxlength="30" value="<?php valor_formulario("velocidad_crecimiento", $fila_actual); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="longevidad" class="form-label">Longevidad</label>
                        <input type="text" class="form-control" id="longevidad" name="longevidad"
                               maxlength="100" value="<?php valor_formulario("longevidad", $fila_actual); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bloque 3: suelo y clima -->
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background-color: rgb(227, 240, 232);">
            <div class="card-body">
                <h5 class="card-title mb-3 pb-2" style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                    Suelo y clima
                </h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="tipo_suelo" class="form-label">Tipo de suelo</label>
                        <textarea class="form-control" id="tipo_suelo" name="tipo_suelo" rows="2"><?php valor_formulario("tipo_suelo", $fila_actual); ?></textarea>
                    </div>
                    <div class="col-md-4">
                        <label for="clima" class="form-label">Clima</label>
                        <input type="text" class="form-control" id="clima" name="clima"
                               maxlength="100" value="<?php valor_formulario("clima", $fila_actual); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="temperatura" class="form-label">Temperatura</label>
                        <input type="text" class="form-control" id="temperatura" name="temperatura"
                               maxlength="50" value="<?php valor_formulario("temperatura", $fila_actual); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="precipitacion" class="form-label">Precipitación</label>
                        <input type="text" class="form-control" id="precipitacion" name="precipitacion"
                               maxlength="50" value="<?php valor_formulario("precipitacion", $fila_actual); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bloque 4: descripción y usos -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3 pb-2" style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                    Descripción y usos
                </h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?php valor_formulario("descripcion", $fila_actual); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="usos" class="form-label">Usos</label>
                        <textarea class="form-control" id="usos" name="usos" rows="3"><?php valor_formulario("usos", $fila_actual); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="cuidados" class="form-label">Cuidados</label>
                        <textarea class="form-control" id="cuidados" name="cuidados" rows="3"><?php valor_formulario("cuidados", $fila_actual); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label for="beneficios_ambientales" class="form-label">Beneficios ambientales</label>
                        <textarea class="form-control" id="beneficios_ambientales" name="beneficios_ambientales" rows="3"><?php valor_formulario("beneficios_ambientales", $fila_actual); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn" style="background-color: rgb(0, 82, 47); color: rgb(227, 240, 232);">
            Guardar cambios
        </button>
        <a class="btn btn-outline-dark" style="color: rgb(0, 82, 47); border-color: rgb(0, 82, 47);"
           href="index.php">Cancelar</a>
    </div>

</form>

<?php } ?>

<?php require "includes/footer.php"; ?>
