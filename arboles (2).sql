-- phpMyAdmin SQL Dump
-- version 5.2.2deb1+deb13u1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 07-12-2026 a las 19:07:24
-- Versión del servidor: 11.8.6-MariaDB-0+deb13u1 from Debian
-- Versión de PHP: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `arboles`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `arboles`
--

CREATE TABLE `arboles` (
  `id` int(11) NOT NULL,
  `nombre_comun` varchar(100) NOT NULL,
  `nombre_cientifico` varchar(150) NOT NULL,
  `familia` varchar(100) DEFAULT NULL,
  `origen` varchar(100) DEFAULT NULL,
  `altura_maxima` varchar(50) DEFAULT NULL,
  `diametro_copa` varchar(50) DEFAULT NULL,
  `velocidad_crecimiento` varchar(30) DEFAULT NULL,
  `longevidad` varchar(100) DEFAULT NULL,
  `tipo_suelo` text DEFAULT NULL,
  `clima` varchar(100) DEFAULT NULL,
  `temperatura` varchar(50) DEFAULT NULL,
  `precipitacion` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `usos` text DEFAULT NULL,
  `cuidados` text DEFAULT NULL,
  `beneficios_ambientales` text DEFAULT NULL,
  `fotografia` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Volcado de datos para la tabla `arboles`
--

INSERT INTO `arboles` (`id`, `nombre_comun`, `nombre_cientifico`, `familia`, `origen`, `altura_maxima`, `diametro_copa`, `velocidad_crecimiento`, `longevidad`, `tipo_suelo`, `clima`, `temperatura`, `precipitacion`, `descripcion`, `usos`, `cuidados`, `beneficios_ambientales`, `fotografia`) VALUES
(1, 'Ahuehuete todos juntos uwu', 'Taxodium mucronatum', 'Cupressaceae', 'México', '40 m', '15 m', 'Medio', '1000 años', 'Húmedo', 'Templado', '-5°C a 30°C', '800-1200 mm', 'Su nombre proviene del náhuatl āhuēhuētl, que significa \"viejo del agua\", debido a su aspecto barbado.', 'Sombra, ornamental, madera', 'Riego abundante, proteger de heladas', 'Control de erosión, captura de CO2', 'Ahuehuete.jpg'),
(2, 'Trueno', 'Ligustrum lucidum', 'Oleaceae', 'Nativo del sur de China, Corea y Japón.', 'De 6 a 15 metros.', '4 m a 8 m', 'Rápida', '30 a 50 años', 'Se adapta a casi cualquier tipo de suelo (arcilloso, arenoso o pobre)', 'Templado a subtropical.', 'Rango óptimo de 10 °C a 30 °C', 'De 600 a 1,500 mm anuales', 'Árbol siempreverde de copa globosa y densa. Tiene corteza grisácea lisa, hojas simples de color verde oscuro', 'Arbolado urbano en banquetas y camellones,', 'Crece bien a pleno sol o semisombra y requiere riego moderado.', 'Tolera muy bien la contaminación del tráfico, aporta sombra permanente todo el año', 'Trueno.jpg'),
(3, 'Fresno', 'Fraxinus', 'Oleaceae', 'México', '20 a 40 metros', '6 a 15 metros', 'Rápido', '80 a 100 años', 'Humedad', 'Templado', '9 °C', '68 mm–0 mm', 'Árbol de gran tamaño, frondoso y de crecimiento rápido.', 'Fines medicinales, ecológicos y fabricación de objetos', 'Luz, ubicación de suelo, riego, abono, fertilización y poda', 'Impacta positivamente tanto a los ecosistemas naturales como a las zonas urbanas.', 'fresno.jpg'),
(4, 'Ciprés mexicano', 'Cupressus lusitanica', 'Cupressaceae', 'Mesoamérica', '30 a 40 metros', '3.5 metros', 'Rápido', 'Entre 40 y 60 años', 'Suelos profundos', 'Templado-frío, con ambientes húmedos o subhúmedos', '10 °C a 25 °C', 'Entre 1,000 y 3,000 mm', 'Conífera perennifolia nativa de México y Centroamérica. Suele medir entre 10 y 30 metros de altura, y puede alcanzar hasta 40 metros en condiciones óptimas.', 'Carpintería, reforestación, ornamentación y medicina tradicional', 'Necesita sol directo, suelo profundo con excelente drenaje y riego moderado para crecer sano y evitar la pudrición de raíces.', 'Purifica el aire y captura carbono durante todo el año; sus raíces protegen el suelo de la erosión y conservan la humedad del ecosistema.', 'cedroblanco.jpg'),
(5, 'Aile', 'Alnus acuminata', 'Betuláceas', 'México', '30 metros', '10 a 15 metros', 'Rápido', 'De 40 a 60 años', 'Suelos húmedos, profundos y bien drenados', 'Templado, húmedo', 'De 10 °C a 24 °C', 'De 1,000 a 2,500 mm anuales', 'Árbol caducifolio de tronco recto, con corteza grisácea a café rojiza.', 'Restauración ecológica y reforestación; el registro también menciona lenticelas marcadas', 'Necesita abundante luz y humedad constante en el suelo durante sus primeros años.', 'Fijación de nitrógeno atmosférico y control de erosión', 'Aile.jpg'),
(6, 'Sáuz', 'Salix bonplandiana', 'Salicaceae (salicáceas)', 'México', '17 a 20 metros', 'Estrecha, columnar y de forma alargada', 'Rápido', '20 y 30 años', 'Ácidos, húmedos y con buen drenaje', 'Templado', '5 °C a 35 °C', '600 a 1,200 mm', 'Árbol nativo de México, de la familia de las Salicáceas y emparentado con el sauce llorón.', 'Ecológicos, medicinales y artesanales', 'Alta necesidad de agua', 'Especie clave para la estabilidad de los humedales, riberas y sistemas lacustres de México.', 'sáuz.jpg'),
(7, 'Tepozán', 'Buddleja cordata', 'Escrofulariáceas', 'Endémica de México', '20 m', '12 m', 'Rápido', '20 a 50 años', 'Bien drenado; textura areno-limosa o pedregosa', 'Templado, subhúmedo, semiseco y semifrío', '6.5 °C a 22 °C', '870 mm y 2,000 mm', 'Árbol o arbusto nativo de México y Guatemala, de crecimiento rápido y gran resistencia. Suele medir entre 5 y 15 metros y puede llegar hasta 20 metros en condiciones favorables.', 'Medicina tradicional, reforestación, jardinería urbana y aprovechamiento forestal', 'Requiere pleno sol, suelo bien drenado y riego moderado.', 'Ayuda a controlar la erosión, restaurar suelos degradados y apoyar a los polinizadores.', 'tepozan.jpg'),
(8, 'Ocote', 'Pinus montezumae', 'pinaceaes', 'Nativo de Mesoamérica', '40 m', '12 m', 'Medio-rápido', '60 a 80 años', 'Bien drenado, de textura arenosa o franca, ligeramente ácido', 'Templado-frío', '11 °C a 24 °C', '650 y 3,000 mm', 'Madera rica en resina aromática y altamente inflamable.', 'Iniciador de fuego; usos forestales, industriales, medicinales tradicionales y culturales', 'Sol directo, suelo muy bien drenado y riego moderado.', 'Control de erosión, recarga hídrica y protección de cuencas, captura de carbono y oxígeno, reforestación y hábitat.', 'ocote.jpg'),
(9, 'Roble', 'Quercus', 'Fagaceae', 'Sureste de Asia', '24 m', '25 m', 'Lento', '150 años', 'Suelos húmedos', 'Templado-caluroso', '6 °C a 19', '600 y 1,000 mm al año', 'Árbol o arbusto longevo del género Quercus y la familia de las Fagáceas.', 'Medicina herbolaria, carpintería y paisajismo', 'Necesita pleno sol, espacio amplio y suelo bien drenado; riego frecuente mientras es joven y podas ligeras a finales de invierno. Luego resiste la sequía.', 'Ayuda a regular el clima y proteger los suelos, además de sostener una amplia biodiversidad.', 'encino.jpg'),
(10, 'Pirul', 'Schinus molle', 'Anacardiaceae', 'Sudamérica', '25 m', '8 m', 'Rápido', '100 años', 'Cualquier terreno', 'Templado-húmedo', '15 °C', '424 mm y 633 mm', 'Árbol perenne y muy resistente, también conocido como falso pimentero o árbol del Perú.', 'Medicina tradicional y gastronomía', 'El pirul requiere sol directo, poco riego con buen drenaje, podas ligeras y espacio amplio lejos de tuberías.', 'Recuperación de suelos y aporte de materia orgánica', 'pirul.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lombrices`
--

CREATE TABLE `lombrices` (
  `id` int(11) NOT NULL,
  `nombre_cientifico` varchar(150) NOT NULL,
  `nombre_comun` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `temperatura` varchar(50) DEFAULT NULL,
  `beneficio` text DEFAULT NULL,
  `fotografia` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Volcado de datos para la tabla `lombrices`
--

INSERT INTO `lombrices` (`id`, `nombre_cientifico`, `nombre_comun`, `descripcion`, `temperatura`, `beneficio`, `fotografia`) VALUES
(1, 'Eisenia foetida', 'Lombriz Roja Californiana', 'Especie más utilizada en lombricomposta a nivel mundial. Procesa rápidamente materia orgánica y produce humus de alta calidad. Ideal para suelos degradados. Producción: Alta velocidad de procesamiento.', '15-25°C', 'Mejora la estructura del suelo', 'Lombrizdecalifornia.jpg'),
(2, 'Lumbricus terrestris', 'Lombriz Común de Tierra', 'Lombriz de mayor tamaño que excava galerías profundas, mejorando la aireación y drenaje del suelo. Excelente para terrenos arcillosos. Profundidad: Hasta 2 metros.', '10-20°C', 'Aireación natural del suelo', 'Lumbricusterrestris.webp'),
(3, 'Eudrilus eugeniae', 'Lombriz Nocturna Africana', 'Especie tropical de gran tamaño, muy eficiente en descomposición de materia orgánica. Produce abundante humus rico en nutrientes esenciales. Tamaño: Hasta 25 cm.', '20-30°C', 'Alto contenido nutricional del humus', 'Eudriluseugeniae.webp');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `password`, `fecha_registro`) VALUES
(1, 'Fernando', 'root', '$2y$12$47dovC0lGTW45X83DgAu/OT2jl/Ba6LDYlx4eI.tlttO4ArQTklwi', '2026-11-30 18:29:40');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `arboles`
--
ALTER TABLE `arboles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `lombrices`
--
ALTER TABLE `lombrices`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `arboles`
--
ALTER TABLE `arboles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `lombrices`
--
ALTER TABLE `lombrices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
