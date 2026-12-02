<?php
// panel.php - Tabla de registros de `arboles`, visible solo después de iniciar sesión.
// La tabla muestra los datos principales y un modal con todos los campos de cada árbol.

require "includes/conexion.php";
session_start();

// Si no hay sesión, volvemos al login
if (empty($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

// Recogemos y borramos el aviso de crear/editar/eliminar
$aviso = "";
if (isset($_SESSION["aviso"])) {
    $aviso = $_SESSION["aviso"];
    unset($_SESSION["aviso"]);
}

// Atajo para imprimir valores seguros en el HTML
function h($valor)
{
    echo htmlspecialchars($valor ?? "", ENT_QUOTES, "UTF-8");
}

// Todos los campos de la tabla `arboles` (arboles.sql)
$sql = "SELECT id, nombre_comun, nombre_cientifico, familia, origen,
               altura_maxima, diametro_copa, velocidad_crecimiento, longevidad,
               tipo_suelo, clima, temperatura, precipitacion,
               descripcion, usos, cuidados, beneficios_ambientales, fotografia
        FROM arboles
        ORDER BY id";

$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

require "includes/header.php";
?>

<h1 class="mb-1" style="color: rgb(0, 82, 47);">
    Bienvenido: <?php h($_SESSION["nombre"] ?? $_SESSION["usuario"] ?? ""); ?>
</h1>
<p class="text-muted mb-4">Gestiona los registros del catálogo de árboles.</p>

<!-- Botón fuera de la tabla, encima de ella -->
<a class="btn mb-3" style="background-color: rgb(0, 82, 47); color: rgb(227, 240, 232);"
   href="crear.php">Crear registro</a>

<?php if ($aviso !== "") { ?>
    <div id="aviso" class="alert alert-success alert-dismissible fade show" role="alert"
         style="background-color: rgb(227, 240, 232); color: rgb(0, 82, 47); border: 2px solid rgb(0, 82, 47);">
        <?php echo htmlspecialchars($aviso, ENT_QUOTES, "UTF-8"); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
    <script>
        // El aviso desaparece solo después de 3 segundos
        document.addEventListener("DOMContentLoaded", function () {
            setTimeout(function () {
                var aviso = document.getElementById("aviso");
                if (aviso) {
                    bootstrap.Alert.getOrCreateInstance(aviso).close();
                }
            }, 3000);
        });
    </script>
<?php } ?>

<!-- Solo las columnas principales: el resto de campos se ven con el botón "Ver" -->
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead style="background-color: rgb(250, 198, 1); color: rgb(0, 82, 47);">
            <tr>
                <th scope="col">Imagen</th>
                <th scope="col">ID</th>
                <th scope="col">Nombre común</th>
                <th scope="col">Nombre científico</th>
                <th scope="col">Origen</th>
                <th scope="col" class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td>
                        <?php if (!empty($fila["fotografia"])) { ?>
                            <img src="img/<?php h($fila["fotografia"]); ?>"
                                 alt="<?php h($fila["nombre_comun"]); ?>"
                                 class="rounded border"
                                 style="width: 56px; height: 56px; object-fit: cover; background-color: rgb(250, 198, 1);">
                        <?php } else { ?>
                            <span class="text-muted">—</span>
                        <?php } ?>
                    </td>
                    <td><?php h($fila["id"]); ?></td>
                    <td class="fw-semibold"><?php h($fila["nombre_comun"]); ?></td>
                    <td><em><?php h($fila["nombre_cientifico"]); ?></em></td>
                    <td><?php h($fila["origen"]); ?></td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">

                            <button type="button" class="btn btn-sm btn-outline-dark"
                                    style="color: rgb(0, 82, 47); border-color: rgb(0, 82, 47);"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detalle<?php h($fila["id"]); ?>">
                                Ver +
                            </button>

                            <a class="btn btn-sm"
                               style="background-color: rgb(250, 198, 1); color: rgb(0, 82, 47);"
                               href="editar.php?id=<?php h($fila["id"]); ?>">Editar</a>

                            <form method="post" action="eliminar.php" class="m-0"
                                  onsubmit="return confirm('¿Eliminar este registro?');">
                                <input type="hidden" name="id" value="<?php h($fila["id"]); ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>

                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Modales: cada uno muestra los 18 campos del registro sin apretar la tabla -->
<?php
// Volvemos a recorrer el resultado para los modales
mysqli_data_seek($resultado, 0);
while ($fila = mysqli_fetch_assoc($resultado)) {
    $id_detalle = $fila["id"];
    ?>
    <div class="modal fade" id="detalle<?php h($id_detalle); ?>" tabindex="-1"
         aria-labelledby="titulo<?php h($id_detalle); ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header" style="background-color: rgb(0, 82, 47); color: rgb(227, 240, 232);">
                    <h5 class="modal-title" id="titulo<?php h($id_detalle); ?>">
                        Detalles de <?php h($fila["nombre_comun"]); ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4 text-center">
                            <?php if (!empty($fila["fotografia"])) { ?>
                                <img src="img/<?php h($fila["fotografia"]); ?>"
                                     alt="<?php h($fila["nombre_comun"]); ?>"
                                     class="img-fluid rounded border"
                                     style="max-height: 260px; object-fit: cover; background-color: rgb(250, 198, 1);">
                            <?php } else { ?>
                                <p class="text-muted">Sin imagen</p>
                            <?php } ?>
                        </div>

                        <div class="col-md-8">
                            <dl class="row mb-0">
                                <dt class="col-sm-4">ID</dt>
                                <dd class="col-sm-8"><?php h($fila["id"]); ?></dd>

                                <dt class="col-sm-4">Nombre común</dt>
                                <dd class="col-sm-8"><?php h($fila["nombre_comun"]); ?></dd>

                                <dt class="col-sm-4">Nombre científico</dt>
                                <dd class="col-sm-8"><?php h($fila["nombre_cientifico"]); ?></dd>

                                <dt class="col-sm-4">Familia</dt>
                                <dd class="col-sm-8"><?php h($fila["familia"]); ?></dd>

                                <dt class="col-sm-4">Origen</dt>
                                <dd class="col-sm-8"><?php h($fila["origen"]); ?></dd>

                                <dt class="col-sm-4">Altura máxima</dt>
                                <dd class="col-sm-8"><?php h($fila["altura_maxima"]); ?></dd>

                                <dt class="col-sm-4">Diámetro de copa</dt>
                                <dd class="col-sm-8"><?php h($fila["diametro_copa"]); ?></dd>

                                <dt class="col-sm-4">Velocidad de crecimiento</dt>
                                <dd class="col-sm-8"><?php h($fila["velocidad_crecimiento"]); ?></dd>

                                <dt class="col-sm-4">Longevidad</dt>
                                <dd class="col-sm-8"><?php h($fila["longevidad"]); ?></dd>

                                <dt class="col-sm-4">Tipo de suelo</dt>
                                <dd class="col-sm-8"><?php h($fila["tipo_suelo"]); ?></dd>

                                <dt class="col-sm-4">Clima</dt>
                                <dd class="col-sm-8"><?php h($fila["clima"]); ?></dd>

                                <dt class="col-sm-4">Temperatura</dt>
                                <dd class="col-sm-8"><?php h($fila["temperatura"]); ?></dd>

                                <dt class="col-sm-4">Precipitación</dt>
                                <dd class="col-sm-8"><?php h($fila["precipitacion"]); ?></dd>

                                <dt class="col-sm-4">Descripción</dt>
                                <dd class="col-sm-8"><?php h($fila["descripcion"]); ?></dd>

                                <dt class="col-sm-4">Usos</dt>
                                <dd class="col-sm-8"><?php h($fila["usos"]); ?></dd>

                                <dt class="col-sm-4">Cuidados</dt>
                                <dd class="col-sm-8"><?php h($fila["cuidados"]); ?></dd>

                                <dt class="col-sm-4">Beneficios ambientales</dt>
                                <dd class="col-sm-8"><?php h($fila["beneficios_ambientales"]); ?></dd>

                                <dt class="col-sm-4">Fotografía</dt>
                                <dd class="col-sm-8"><?php h($fila["fotografia"]); ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <a class="btn btn-sm"
                       style="background-color: rgb(250, 198, 1); color: rgb(0, 82, 47);"
                       href="editar.php?id=<?php h($id_detalle); ?>">Editar</a>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>

            </div>
        </div>
    </div>
<?php } ?>

<?php require "includes/footer.php"; ?>
