<?php
// detalle.php - Muestra todos los campos de un árbol de la tabla `arboles`.
// Recibe el id por la URL: detalle.php?id=1

require "includes/conexion.php";
require "includes/header.php";

// Convertimos el id a entero para evitar consultas con datos raros en la URL
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// Todos los campos de la tabla, en el mismo orden del script arboles.sql
$sql = "SELECT id, nombre_comun, nombre_cientifico, familia, origen,
               altura_maxima, diametro_copa, velocidad_crecimiento, longevidad,
               tipo_suelo, clima, temperatura, precipitacion,
               descripcion, usos, cuidados, beneficios_ambientales, fotografia
        FROM arboles
        WHERE id = $id";

$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

if (mysqli_num_rows($resultado) === 0) { ?>
    <div class="alert" style="background-color: rgb(250, 198, 1); color: rgb(0, 82, 47);">
        No se encontró el árbol solicitado.
    </div>
    <a class="btn btn-sm" style="background-color: rgb(0, 82, 47); color: rgb(227, 240, 232);"
       href="index.php">Volver al catálogo</a>
<?php } else {
    $fila = mysqli_fetch_assoc($resultado);
?>

<a class="btn btn-sm mb-3" style="background-color: rgb(0, 82, 47); color: rgb(227, 240, 232);"
   href="index.php">&larr; Volver al catálogo</a>

<div class="row g-4">

    <!-- Imagen del árbol -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="background-color: rgb(227, 240, 232);">
            <img src="img/<?php echo htmlspecialchars($fila["fotografia"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                 class="card-img-top"
                 alt="Fotografía de <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                 style="object-fit: cover; background-color: rgb(250, 198, 1);">
        </div>
    </div>

    <!-- Datos organizados en cuatro bloques -->
    <div class="col-md-8">
        <h1 class="h3 mb-1" style="color: rgb(0, 82, 47);">
            <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>
        </h1>
        <p class="text-muted mb-4">
            <em><?php echo htmlspecialchars($fila["nombre_cientifico"] ?? "", ENT_QUOTES, "UTF-8"); ?></em>
        </p>

        <div class="row g-3">

            <!-- Bloque 1: identificación -->
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3 pb-2"
                            style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                            Identificación
                        </h5>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">ID</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["id"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Nombre común</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Nombre científico</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["nombre_cientifico"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Familia</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["familia"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Origen</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["origen"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Fotografía</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["fotografia"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Bloque 2: tamaño y crecimiento -->
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="background-color: rgb(227, 240, 232);">
                    <div class="card-body">
                        <h5 class="card-title mb-3 pb-2"
                            style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                            Tamaño y crecimiento
                        </h5>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Altura máxima</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["altura_maxima"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Diámetro de copa</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["diametro_copa"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Velocidad de crecimiento</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["velocidad_crecimiento"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Longevidad</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["longevidad"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Bloque 3: suelo y clima -->
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3 pb-2"
                            style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                            Suelo y clima
                        </h5>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Tipo de suelo</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["tipo_suelo"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Clima</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["clima"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Temperatura</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["temperatura"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Precipitación</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["precipitacion"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Bloque 4: descripción y usos -->
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="background-color: rgb(227, 240, 232);">
                    <div class="card-body">
                        <h5 class="card-title mb-3 pb-2"
                            style="color: rgb(0, 82, 47); border-bottom: 3px solid rgb(250, 198, 1);">
                            Descripción y usos
                        </h5>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Descripción</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["descripcion"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Usos</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["usos"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Cuidados</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["cuidados"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>

                            <dt class="col-sm-4">Beneficios ambientales</dt>
                            <dd class="col-sm-8"><?php echo htmlspecialchars($fila["beneficios_ambientales"] ?? "", ENT_QUOTES, "UTF-8"); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php } ?>

<?php require "includes/footer.php"; ?>
