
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
    /* ESTILOS GENERALES */
    .catalogo-arboles {
        background-color: #f5f8f3;
        padding-bottom: 40px;
    }

    /* BANNER PRINCIPAL */
    .banner-arboles {
        min-height: 380px;
        display: flex;
        align-items: center;
        background:
            linear-gradient(
                90deg,
                rgba(0, 55, 31, 0.88),
                rgba(0, 82, 47, 0.48)
            ),
            url('img/WhatsApp Image 2026-11-30 at 1.48.04 PM.jpeg')
            center/cover no-repeat;
        border-radius: 0 0 25px 25px;
        margin-bottom: 55px;
    }

    .banner-contenido {
        max-width: 750px;
        padding: 65px 20px;
    }

    .banner-etiqueta {
        display: inline-block;
        background-color: rgba(255,255,255,0.18);
        color: white;
        padding: 8px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        margin-bottom: 18px;
        letter-spacing: 1px;
    }

    .banner-arboles h1 {
        color: white;
        font-size: clamp(2.3rem, 5vw, 3.7rem);
        font-weight: 800;
        margin-bottom: 15px;
    }

    .banner-arboles p {
        color: #edf5ed;
        font-size: 1.15rem;
        line-height: 1.7;
    }

    /* INTRODUCCIÓN */
    .intro-arboles {
        max-width: 800px;
        margin: 0 auto 45px;
        text-align: center;
    }

    .intro-etiqueta {
        color: #75a85a;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.8rem;
    }

    .intro-arboles h2 {
        color: #00522f;
        font-size: 2.3rem;
        font-weight: 800;
        margin: 10px 0;
    }

    .intro-arboles p {
        color: #64766a;
        line-height: 1.8;
    }

    .titulo-linea {
        width: 65px;
        height: 4px;
        background-color: #75ad54;
        border-radius: 10px;
        margin: 15px auto 20px;
    }

    /* TARJETAS */
    .arbol-card {
        background-color: white;
        border: 1px solid #e6eee6;
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 5px 18px rgba(0, 65, 35, 0.07);
        transition: all 0.3s ease;
    }

    .arbol-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 14px 30px rgba(0, 65, 35, 0.16);
    }

    .arbol-imagen {
        height: 220px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .arbol-card:hover .arbol-imagen {
        transform: scale(1.04);
    }

    .arbol-imagen-contenedor {
        overflow: hidden;
        position: relative;
        background-color: #e3f0e8;
    }

    .arbol-card-body {
        padding: 22px;
    }

    .arbol-nombre {
        color: #00522f;
        font-size: 1.2rem;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .arbol-cientifico {
        color: #85938a;
        font-size: 0.9rem;
        margin-bottom: 20px;
    }

    .arbol-familia {
        display: inline-block;
        background-color: #e7f2e5;
        color: #087443;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .arbol-ver {
        display: block;
        margin-top: 20px;
        color: #087443;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .arbol-ver span {
        transition: margin-left 0.3s ease;
        display: inline-block;
    }

    .arbol-card:hover .arbol-ver span {
        margin-left: 7px;
    }

    /* SIN REGISTROS */
    .sin-arboles {
        background-color: white;
        padding: 45px 20px;
        border-radius: 18px;
        text-align: center;
        color: #668071;
        box-shadow: 0 5px 20px rgba(0, 65, 35, 0.07);
    }

    /* SECCIÓN LOMBRICES */
    .seccion-lombrices {
        background-color: white;
        border-radius: 22px;
        padding: 30px;
        margin-top: 65px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(0, 65, 35, 0.08);
        border: 1px solid #e7eee7;
    }

    .lombrices-imagen {
        width: 100%;
        height: 270px;
        object-fit: cover;
        border-radius: 16px;
    }

    .lombrices-titulo {
        color: #00522f;
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .lombrices-texto {
        color: #58685e;
        line-height: 1.8;
        font-size: 0.96rem;
    }

    .btn-lombrices {
        display: inline-block;
        background-color: #00522f;
        color: white;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 9px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-lombrices:hover {
        background-color: #087443;
        color: white;
        transform: translateY(-2px);
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .banner-arboles {
            min-height: 310px;
            border-radius: 0 0 18px 18px;
            background-position: center;
        }

        .banner-contenido {
            padding: 45px 15px;
        }

        .banner-arboles h1 {
            font-size: 2.2rem;
        }

        .intro-arboles h2 {
            font-size: 1.9rem;
        }

        .arbol-imagen {
            height: 230px;
        }

        .seccion-lombrices {
            padding: 18px;
            margin-top: 45px;
        }

        .lombrices-imagen {
            height: 220px;
            margin-bottom: 20px;
        }

        .lombrices-titulo {
            font-size: 1.5rem;
        }
    }
</style>

<div class="catalogo-arboles">

    <!-- BANNER PRINCIPAL -->

    <section class="banner-arboles">

        <div class="container">

            <div class="banner-contenido">

                <span class="banner-etiqueta">
                    NATURALEZA Y BIODIVERSIDAD
                </span>

                <h1>
                    Catálogo de Árboles
                </h1>

                <p>
                    Descubre la diversidad de especies arbóreas,
                    sus características y la importancia que tienen
                    para conservar nuestros ecosistemas.
                </p>

            </div>

        </div>

    </section>


    <div class="container">

        <!-- INTRODUCCIÓN -->

        <section class="intro-arboles">

            <span class="intro-etiqueta">
                Explora y conoce
            </span>

            <h2>
                Nuestras especies de árboles
            </h2>

            <div class="titulo-linea"></div>

            <p>
                Explora nuestra colección de especies arbóreas.
                Selecciona cualquier tarjeta para consultar su ficha
                técnica completa y conocer más sobre sus características
                y cuidados.
            </p>

        </section>


        <!-- CATÁLOGO DE ÁRBOLES -->

        <?php if (mysqli_num_rows($resultado) === 0) { ?>

            <div class="sin-arboles">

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
                            style="color: inherit;"
                        >

                            <div class="arbol-card">

                                <div class="arbol-imagen-contenedor">

                                    <img
                                        src="img/<?php echo htmlspecialchars($fila["fotografia"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                        class="arbol-imagen"
                                        alt="Fotografía de <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                        loading="lazy"
                                    >

                                </div>

                                <div class="arbol-card-body">

                                    <h5 class="arbol-nombre">

                                        <?php echo htmlspecialchars($fila["nombre_comun"] ?? "", ENT_QUOTES, "UTF-8"); ?>

                                    </h5>

                                    <p class="arbol-cientifico">

                                        <em>
                                            <?php echo htmlspecialchars($fila["nombre_cientifico"] ?? "", ENT_QUOTES, "UTF-8"); ?>
                                        </em>

                                    </p>

                                    <?php if (!empty($fila["familia"])) { ?>

                                        <span class="arbol-familia">

                                            <?php echo htmlspecialchars($fila["familia"], ENT_QUOTES, "UTF-8"); ?>

                                        </span>

                                    <?php } ?>

                                    <div class="arbol-ver">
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

        <section class="seccion-lombrices">

            <div class="row align-items-center g-4">

                <div class="col-12 col-md-5">

                    <img
                        src="img/common-earthworm-lob-worm-burrowing-into-the-ground-in-garden-lawn.webp"
                        alt="Lombrices de tierra en el suelo"
                        class="lombrices-imagen"
                        loading="lazy"
                    >

                </div>

                <div class="col-12 col-md-7">

                    <span class="intro-etiqueta">
                        Un ecosistema saludable
                    </span>

                    <h3 class="lombrices-titulo">
                        Las lombrices y su importancia para los árboles
                    </h3>

                    <p class="lombrices-texto">

                        Las lombrices de tierra son esenciales para
                        preparar y mantener suelos saludables antes y
                        después de plantar nuevos árboles. Al excavar
                        galerías subterráneas, airean la tierra compactada
                        y permiten que el agua de lluvia se filtre
                        directamente hacia las raíces jóvenes.

                    </p>

                    <p class="lombrices-texto">

                        Además, transforman la materia orgánica en
                        <strong>humus</strong>, un fertilizante natural
                        rico en nutrientes que favorece el crecimiento
                        de los árboles y contribuye a mejorar la calidad
                        del suelo en zonas reforestadas.

                    </p>

                    <a href="lombrices.php" class="btn-lombrices">

                        Ver catálogo de lombrices →

                    </a>

                </div>

            </div>

        </section>

    </div>

</div>

<?php require "includes/footer.php"; ?>
