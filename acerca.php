<?php
$titulo_pagina = "Acerca de | Reforestación";
require "includes/header.php";
?>

<style>
    .about-page {
        --about-forest: #124b35;
        --about-leaf: #5e8c4a;
        --about-cream: #f5f4ec;
        --about-ink: #273c31;
        color: var(--about-ink);
        margin: -1.5rem -0.75rem 0;
        overflow: hidden;
    }
    .about-page .about-hero {
        position: relative;
        min-height: 360px;
        display: flex;
        align-items: center;
        background: linear-gradient(90deg, rgba(12,48,34,.92) 0%, rgba(12,48,34,.76) 48%, rgba(12,48,34,.18) 100%), url('img/Ahuehuete.jpg') center 44%/cover no-repeat;
        border-radius: 0 0 28px 28px;
        color: white;
        padding: clamp(35px, 7vw, 76px);
    }
    .about-page .about-hero-copy { max-width: 690px; }
    .about-page .about-kicker {
        display: inline-block;
        color: #d9e8c4;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .16em;
        text-transform: uppercase;
        margin-bottom: 15px;
    }
    .about-page .about-hero h1 {
        font-size: clamp(2.5rem, 6vw, 4.6rem);
        font-weight: 800;
        letter-spacing: -.04em;
        line-height: 1.02;
        margin: 0 0 16px;
    }
    .about-page .about-hero h1 em { color: #b9d892; font-style: normal; }
    .about-page .about-hero p { max-width: 610px; color: rgba(255,255,255,.88); font-size: clamp(1rem, 2vw, 1.2rem); margin: 0; }
    .about-page .about-section { padding: clamp(42px, 6vw, 72px) clamp(18px, 5vw, 64px); }
    .about-page .about-eyebrow { color: var(--about-leaf); font-size: .76rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    .about-page .about-heading { color: var(--about-forest); font-size: clamp(1.9rem, 3.5vw, 2.8rem); font-weight: 800; letter-spacing: -.035em; line-height: 1.08; }
    .about-page .about-lead { color: #627267; font-size: 1.05rem; line-height: 1.8; }
    .about-page .general-goal {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(260px, .85fr);
        align-items: stretch;
        gap: clamp(20px, 4vw, 48px);
        background: var(--about-cream);
        border: 1px solid #e8e8dc;
        border-radius: 24px;
        padding: clamp(22px, 4vw, 42px);
    }
    .about-page .goal-quote {
        border-left: 4px solid #9abc6a;
        padding-left: 20px;
        color: #344a3a;
        font-size: clamp(1.08rem, 2vw, 1.28rem);
        line-height: 1.75;
    }
    .about-page .goal-photo {
        min-height: 250px;
        overflow: hidden;
        border-radius: 18px;
        position: relative;
        background: #dfe8d6;
    }
    .about-page .goal-photo img { width: 100%; height: 100%; min-height: 250px; object-fit: cover; display: block; }
    .about-page .goal-photo span {
        position: absolute; left: 14px; bottom: 14px;
        background: rgba(255,255,255,.92); color: var(--about-forest);
        border-radius: 999px; padding: 7px 12px; font-size: .78rem; font-weight: 700;
    }
    .about-page .specific-intro { max-width: 700px; margin-bottom: 28px; }
    .about-page .specific-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
    .about-page .specific-card {
        background: #fff; border: 1px solid #e6eae2; border-radius: 18px;
        overflow: hidden; box-shadow: 0 8px 22px rgba(28,65,42,.06);
        height: 100%;
    }
    .about-page .specific-card img { display: block; width: 100%; height: 150px; object-fit: cover; }
    .about-page .specific-card-body { padding: 19px; }
    .about-page .specific-number { color: #87a66e; font-size: .78rem; font-weight: 800; letter-spacing: .1em; }
    .about-page .specific-card h3 { color: var(--about-forest); font-size: 1.1rem; font-weight: 800; margin: 7px 0 9px; }
    .about-page .specific-card p { color: #647368; font-size: .93rem; line-height: 1.65; margin: 0; }
    .about-page .project-note {
        background: var(--about-forest); color: #fff; border-radius: 22px;
        padding: clamp(25px, 4vw, 42px); display: flex; align-items: center;
        justify-content: space-between; gap: 24px;
    }
    .about-page .project-note h2 { font-size: clamp(1.5rem, 3vw, 2.15rem); font-weight: 800; margin: 0 0 8px; }
    .about-page .project-note p { color: #dce8dc; line-height: 1.7; max-width: 760px; margin: 0; }
    .about-page .project-mark { flex: 0 0 auto; font-size: 3.2rem; color: #b9d892; }
    .about-page .about-actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 22px; }
    .about-page .about-actions a { text-decoration: none; }
    @media (max-width: 900px) {
        .about-page .specific-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 650px) {
        .about-page .about-hero { min-height: 330px; background-position: 58% center; }
        .about-page .general-goal { grid-template-columns: 1fr; }
        .about-page .goal-photo, .about-page .goal-photo img { min-height: 210px; }
        .about-page .specific-grid { grid-template-columns: 1fr; }
        .about-page .specific-card img { height: 190px; }
        .about-page .project-note { align-items: flex-start; }
        .about-page .project-mark { font-size: 2.3rem; }
    }
</style>

<div class="about-page">
    <section class="about-hero" aria-labelledby="about-title">
        <div class="about-hero-copy">
            <span class="about-kicker">CBTa No. 35 · Proyecto de reforestación</span>
            <h1 id="about-title">Conocer para cuidar.<br><em>Reforestar para crecer.</em></h1>
            <p>Un espacio para acercar información sobre árboles, lombrices y el valor de los ecosistemas, como parte de una iniciativa de conciencia y participación ambiental.</p>
        </div>
    </section>

    <section class="about-section" aria-labelledby="objetivo-general">
        <div class="general-goal">
            <div>
                <span class="about-eyebrow">Nuestro propósito</span>
                <h2 class="about-heading mt-2" id="objetivo-general">Objetivo general</h2>
                <p class="goal-quote mb-3">Contribuir a la restauración del ecosistema local mediante acciones de reforestación participativa en zonas afectadas por la deforestación alrededor del CBTa No. 35, promoviendo la conciencia ambiental entre la comunidad escolar y local.</p>
                <p class="about-lead mb-0">Este catálogo acompaña ese propósito reuniendo información que ayuda a conocer distintas especies y comprender mejor el entorno natural.</p>
            </div>
            <figure class="goal-photo mb-0">
                <img src="img/Ahuehuete.jpg" alt="Árbol ahuehuete, una de las especies incluidas en el catálogo" loading="lazy">
                <span>Conocer las especies es el primer paso</span>
            </figure>
        </div>
    </section>

    <section class="about-section pt-0" aria-labelledby="objetivos-especificos">
        <div class="specific-intro">
            <span class="about-eyebrow">Del conocimiento a la acción</span>
            <h2 class="about-heading mt-2" id="objetivos-especificos">Objetivos específicos</h2>
            <p class="about-lead mb-0">El proyecto integra información, aprendizaje y participación para acercar el cuidado del ambiente a la comunidad.</p>
        </div>
        <div class="specific-grid">
            <article class="specific-card">
                <img src="img/encino.jpg" alt="Roble, árbol del género Quercus" loading="lazy">
                <div class="specific-card-body">
                    <span class="specific-number">01 · INFORMAR</span>
                    <h3>Conocer las especies</h3>
                    <p>Reunir en un catálogo características, nombres y datos de distintas especies arbóreas para facilitar su consulta.</p>
                </div>
            </article>
            <article class="specific-card">
                <img src="img/Aile.jpg" alt="Aile, especie arbórea del catálogo" loading="lazy">
                <div class="specific-card-body">
                    <span class="specific-number">02 · COMPRENDER</span>
                    <h3>Valorar sus aportes</h3>
                    <p>Dar a conocer los usos, cuidados y beneficios ambientales asociados a los árboles y a la biodiversidad.</p>
                </div>
            </article>
            <article class="specific-card">
                <img src="img/common-earthworm-lob-worm-burrowing-into-the-ground-in-garden-lawn.webp" alt="Lombriz de tierra en el suelo" loading="lazy">
                <div class="specific-card-body">
                    <span class="specific-number">03 · RELACIONAR</span>
                    <h3>Reconocer la vida del suelo</h3>
                    <p>Mostrar cómo organismos como las lombrices se relacionan con la salud del suelo y el equilibrio del ecosistema.</p>
                </div>
            </article>
            <article class="specific-card">
                <img src="img/tepozan.jpg" alt="Tepozán, especie arbórea del catálogo" loading="lazy">
                <div class="specific-card-body">
                    <span class="specific-number">04 · PARTICIPAR</span>
                    <h3>Promover conciencia ambiental</h3>
                    <p>Motivar a la comunidad escolar y local a informarse y sumarse responsablemente a acciones de cuidado y reforestación.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="about-section pt-0">
        <div class="project-note">
            <div>
                <h2>Un proyecto que conecta naturaleza y aprendizaje</h2>
                <p>La reforestación requiere elegir especies adecuadas para cada lugar, cuidar los árboles después de plantarlos y trabajar en comunidad. La información de este sitio es un apoyo para aprender; cualquier intervención en el plantel debe coordinarse y contar con autorización.</p>
                <div class="about-actions">
                    <a class="btn btn-light text-success fw-semibold" href="index.php">Explorar árboles</a>
                    <a class="btn btn-outline-light fw-semibold" href="lombrices.php">Conocer las lombrices</a>
                </div>
            </div>
            <span class="project-mark" aria-hidden="true">✳</span>
        </div>
    </section>
</div>

<?php require "includes/footer.php"; ?>
