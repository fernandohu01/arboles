
<?php

require "includes/conexion.php";
require "includes/header.php";

$sql = "SELECT id, nombre_comun, nombre_cientifico, descripcion, temperatura, beneficio, fotografia
        FROM lombrices
        ORDER BY nombre_comun";

$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>

<style>
    .catalogo-lombrices {
        background-color: #f5f8f3;
        padding: 45px 0;
    }

    .catalogo-titulo {
        color: #00522f;
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .catalogo-subtitulo {
        color: #668071;
        font-size: 1.05rem;
        margin-bottom: 45px;
    }

    .lombriz-card {
        background: #ffffff;
        border-radius: 22px;
        overflow: hidden;
        margin-bottom: 35px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0, 65, 35, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #e7eee7;
    }

    .lombriz-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0, 65, 35, 0.14);
    }

    .lombriz-imagen {
        width: 100%;
        height: 320px;
        object-fit: contain;
        border-radius: 16px;
        background-color: #f4f7f1;
        padding: 10px;
    }

    .lombriz-nombre {
        color: #00522f;
        font-size: 1.9rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .lombriz-cientifico {
        color: #84948a;
        font-size: 1rem;
        margin-bottom: 25px;
    }

    .lombriz-seccion {
        margin-bottom: 18px;
    }

    .lombriz-seccion h6 {
        color: #087443;
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .lombriz-seccion p {
        color: #53645a;
        font-size: 0.95rem;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .lombriz-linea {
        width: 55px;
        height: 4px;
        background: #75ad54;
        border-radius: 10px;
        margin: 12px 0 20px;
    }

    .lombriz-vacio {
        background: white;
        padding: 45px 20px;
        border-radius: 18px;
        color: #668071;
        box-shadow: 0 5px 20px rgba(0, 65, 35, 0.07);
    }

    @media (max-width: 767px) {
        .catalogo-titulo {
            font-size: 2rem;
        }

        .lombriz-card {
            padding: 18px;
        }

        .lombriz-imagen {
            height: 240px;
            margin-bottom: 20px;
        }

        .lombriz-nombre {
            font-size: 1.6rem;
        }
    }
</style>

<div class="catalogo-lombrices">

    <div class="container">

        <div class="text-center">
            <h1 class="catalogo-titulo">
                Catálogo de Lombrices
            </h1>

            <div class="lombriz-linea mx-auto"></div>

            <p class="catalogo-subtitulo">
                Conoce las diferentes especies de lombrices,
                sus características y beneficios para el medio ambiente.
            </p>
        </div>

        <?php if (mysqli_num_rows($resultado) === 0) { ?>

            <div class="lombriz-vacio text-center">
                <h4>No hay lombrices registradas</h4>
                <p class="mb-0">
                    Actualmente no hay información disponible en el catálogo.
                </p>
            </div>

        <?php } else { ?>

            <?php $contador = 0; ?>

            <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>

                <div class="lombriz-card">

                    <div class="row align-items-center g-4">

                        <?php if ($contador % 2 == 0) { ?>

                            <!-- Texto a la izquierda -->

                            <div class="col-12 col-md-6">

                                <h2 class="lombriz-nombre">
                                    <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>
                                </h2>

                                <h5 class="lombriz-cientifico">
                                    <em>
                                        <?php echo htmlspecialchars($fila["nombre_cientifico"] ?? "", ENT_QUOTES, "UTF-8"); ?>
                                    </em>
                                </h5>

                                <div class="lombriz-seccion">
                                    <h6>Descripción</h6>
                                    <p>
                                        <?php echo nl2br(htmlspecialchars($fila["descripcion"] ?? "", ENT_QUOTES, "UTF-8")); ?>
                                    </p>
                                </div>

                                <div class="lombriz-seccion">
                                    <h6>Temperatura</h6>
                                    <p>
                                        <?php echo nl2br(htmlspecialchars($fila["temperatura"] ?? "", ENT_QUOTES, "UTF-8")); ?>
                                    </p>
                                </div>

                                <div class="lombriz-seccion">
                                    <h6>Beneficios</h6>
                                    <p>
                                        <?php echo nl2br(htmlspecialchars($fila["beneficio"] ?? "", ENT_QUOTES, "UTF-8")); ?>
                                    </p>
                                </div>

                            </div>

                            <!-- Imagen a la derecha -->

                            <div class="col-12 col-md-6 text-center">

                                <img
                                    src="img/<?php echo htmlspecialchars($fila["fotografia"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    class="lombriz-imagen"
                                    alt="Fotografía de <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    loading="lazy"
                                >

                            </div>

                        <?php } else { ?>

                            <!-- Imagen a la izquierda -->

                            <div class="col-12 col-md-6 text-center">

                                <img
                                    src="img/<?php echo htmlspecialchars($fila["fotografia"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    class="lombriz-imagen"
                                    alt="Fotografía de <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    loading="lazy"
                                >

                            </div>

                            <!-- Texto a la derecha -->

                            <div class="col-12 col-md-6">

                                <h2 class="lombriz-nombre">
                                    <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>
                                </h2>

                                <h5 class="lombriz-cientifico">
                                    <em>
                                        <?php echo htmlspecialchars($fila["nombre_cientifico"] ?? "", ENT_QUOTES, "UTF-8"); ?>
                                    </em>
                                </h5>

                                <div class="lombriz-seccion">
                                    <h6>Descripción</h6>
                                    <p>
                                        <?php echo nl2br(htmlspecialchars($fila["descripcion"] ?? "", ENT_QUOTES, "UTF-8")); ?>
                                    </p>
                                </div>

                                <div class="lombriz-seccion">
                                    <h6>Temperatura</h6>
                                    <p>
                                        <?php echo nl2br(htmlspecialchars($fila["temperatura"] ?? "", ENT_QUOTES, "UTF-8")); ?>
                                    </p>
                                </div>

                                <div class="lombriz-seccion">
                                    <h6>Beneficios</h6>
                                    <p>
                                        <?php echo nl2br(htmlspecialchars($fila["beneficio"] ?? "", ENT_QUOTES, "UTF-8")); ?>
                                    </p>
                                </div>

                            </div>

                        <?php } ?>

                    </div>

                </div>

                <?php $contador++; ?>

            <?php } ?>

        <?php } ?>

    </div>

</div>

<?php require "includes/footer.php"; ?>
