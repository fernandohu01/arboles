
<?php
// index.php - Catálogo de árboles
require "includes/conexion.php";
require "includes/header.php";

$sql = "SELECT id, nombre_comun, nombre_cientifico, familia, fotografia
        FROM arboles
        ORDER BY nombre_comun";

$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>

<style>
        body {
    background-color: #f5f7f2;
}

body > nav.navbar {
    background-color: #173f35 !important;
}

.banner-arboles {
    min-height: 430px;
    border-radius: 0 0 28px 28px;
}

.banner-arboles h1 {
    max-width: 650px;
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    line-height: 1.05;
}

.card {
    transition: transform 180ms ease, box-shadow 180ms ease;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 30px rgba(23, 63, 53, 0.15) !important;
}

.arbol-imagen {
    height: 240px;
    object-fit: cover;
    transition: transform 250ms ease;
}

.card:hover .arbol-imagen {
    transform: scale(1.04);
}
.banner-arboles {
    min-height: 380px;
    background: linear-gradient(90deg, rgba(0,55,31,.88), rgba(0,82,47,.48)), url('img/WhatsApp Image 2026-11-30 at 1.48.04 PM.jpeg') center/cover no-repeat;
}
.arbol-imagen {
    height: 220px;
    object-fit: cover;
}
@media (max-width: 767px) {
    .banner-arboles { min-height: 310px; }
    .arbol-imagen { height: 230px; }
}
</style>

<div class="bg-light pb-5">

    <!-- BANNER PRINCIPAL -->

    <section class="banner-arboles d-flex align-items-center rounded-bottom mb-5">

        <div class="container">

            <div class="py-5 px-3">

                <span class="d-inline-block bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill small mb-3">
                    NATURALEZA Y BIODIVERSIDAD
                </span>

                <h1 class="display-4 fw-bold text-white mb-3">
                    Catálogo de Árboles
                </h1>

                <p class="lead text-white">
                    Descubre la diversidad de especies arbóreas,
                    sus características y la importancia que tienen
                    para conservar nuestros ecosistemas.
                </p>

            </div>

        </div>

    </section>


    <div class="container">

        <!-- INTRODUCCIÓN -->

        <section class="text-center mx-auto mb-5" style="max-width:800px;">

            <span class="text-success fw-bold text-uppercase small">
                Explora y conoce
            </span>

            <h2 class="h2 fw-bold text-success my-2">
                Nuestras especies de árboles
            </h2>

            <div class="bg-success rounded mx-auto my-3" style="width:65px;height:4px;"></div>

            <p class="text-secondary">
                Explora nuestra colección de especies arbóreas.
                Selecciona cualquier tarjeta para consultar su ficha
                técnica completa y conocer más sobre sus características
                y cuidados.
            </p>

        </section>


        <!-- CATÁLOGO DE ÁRBOLES -->

        <?php if (mysqli_num_rows($resultado) === 0) { ?>

            <div class="bg-white p-5 rounded-4 text-center text-success shadow-sm">

                <h4>No hay árboles registrados</h4>

                <p class="mb-0">
                    Actualmente no hay especies disponibles en el catálogo.
                </p>

            </div>

        <?php } else { ?>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">

                <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>

                    <div class="col">

                        <a
                            href="detalle.php?id=<?php echo urlencode((string)($fila["id"] ?? "")); ?>"
                            class="text-decoration-none"
                            class="text-decoration-none text-body"
                        >

                            <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm">

                                <div class="overflow-hidden bg-success-subtle">

                                    <img
                                        src="img/<?php echo htmlspecialchars($fila["fotografia"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                        class="arbol-imagen card-img-top w-100"
                                        alt="Fotografía de <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                        loading="lazy"
                                    >

                                </div>

                                <div class="card-body p-4">

                                    <h5 class="card-title text-success fw-bold">

                                        <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>

                                    </h5>

                                    <p class="text-secondary small mb-3">

                                        <em>
                                            <?php echo htmlspecialchars($fila["nombre_cientifico"] ?? "", ENT_QUOTES, "UTF-8"); ?>
                                        </em>

                                    </p>

                                    <?php if (!empty($fila["familia"])) { ?>

                                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3 py-2">

                                            <?php echo htmlspecialchars($fila["familia"], ENT_QUOTES, "UTF-8"); ?>

                                        </span>

                                    <?php } ?>

                                    <div class="d-block mt-3 text-success fw-bold small">
                                        Conocer más <span>→</span>
                                    </div>

                                </div>

                            </div>

                        </a>

                    </div>

                <?php } ?>

            </div>

        <?php } ?>


        <!-- SECCIÓN SOBRE LAS LOMBRICES -->

        <section class="card border-0 rounded-4 shadow-sm p-4 mt-5 mb-4">

            <div class="row align-items-center g-4">

                <div class="col-12 col-md-5">

                    <img
                        src="img/common-earthworm-lob-worm-burrowing-into-the-ground-in-garden-lawn.webp"
                        alt="Lombrices de tierra en el suelo"
                        class="img-fluid w-100 rounded-4 mb-3 mb-md-0"
                        loading="lazy"
                    >

                </div>

                <div class="col-12 col-md-7">

                    <span class="text-success fw-bold text-uppercase small">
                        Un ecosistema saludable
                    </span>

                    <h3 class="h3 text-success fw-bold mb-3">
                        Las lombrices y su importancia para los árboles
                    </h3>

                    <p class="text-secondary">

                        Las lombrices de tierra son esenciales para
                        preparar y mantener suelos saludables antes y
                        después de plantar nuevos árboles. Al excavar
                        galerías subterráneas, airean la tierra compactada
                        y permiten que el agua de lluvia se filtre
                        directamente hacia las raíces jóvenes.

                    </p>

                    <p class="text-secondary">

                        Además, transforman la materia orgánica en
                        <strong>humus</strong>, un fertilizante natural
                        rico en nutrientes que favorece el crecimiento
                        de los árboles y contribuye a mejorar la calidad
                        del suelo en zonas reforestadas.

                    </p>

                    <a href="lombrices.php" class="btn btn-success mt-2">

                        Ver catálogo de lombrices →

                    </a>

                </div>

            </div>

        </section>

    </div>

</div>

<?php require "includes/footer.php"; ?>
