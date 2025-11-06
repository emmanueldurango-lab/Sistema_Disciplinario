-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 21-10-2025 a las 20:11:33
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema_disciplinario`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `apellido` varchar(100) DEFAULT NULL,
  `id_falta` int(11) DEFAULT NULL,
  `pasword` varchar(100) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `encargado`
--

CREATE TABLE `encargado` (
  `id_encargado` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `apellidos` varchar(255) DEFAULT NULL,
  `id_falta` int(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `encargado`
--

INSERT INTO `encargado` (`id_encargado`, `nombre`, `apellidos`, `id_falta`, `password`, `correo`, `foto_perfil`) VALUES
(1222, 'Miguel ', 'Penagos Parra', NULL, '$2y$10$frrCBUQTWYZxTioGD2aAiuuVb1UtQKcH6PxtRhui2gJmSIMa6AP1i', 'Penagospa12@gmail.com', 'encargado_1222.png'),
(2333, 'cluadia', 'patricia londoño', NULL, '$2y$10$TGdCMNf4G8.qdkKx92PXheRI2MDW56qSRKZtCT7pXDHAyPCiKP.mK', 'claudia@gmail.com', 'encargado_2333.png'),
(987654321, 'Maria Isabel', 'Castro Espinosa', NULL, '$2y$10$4qyRLCWtq1PWq6cmwUmYaucKg67JGyFooZhceU79awNvFjfrDB6H.', 'Maria@gmail.com', '../imagenes/encargados/Foto perfil.png'),
(1011400099, 'Emmanuel', 'Durango Londoño', NULL, '$2y$10$OTq6uB3nVqU4bEM3DrlhvuFtGfuZ769WNl2kP.W8lYowD76s9Ffdq', 'emmanuel@gmail.com', 'encargado_1011400099.jpeg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

CREATE TABLE `estudiante` (
  `id_estudiante` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `id_falta` int(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudiante`
--

INSERT INTO `estudiante` (`id_estudiante`, `nombre`, `apellidos`, `id_falta`, `password`, `correo`, `foto_perfil`) VALUES
(987654321, 'Maria Isabel', 'Castro Espinosa', NULL, '$2y$10$KGlyxuYFvvFNHlNL7t3gzu0x3/Uy7cf9ixXdBnbmGDZOdvZqEjQmC', 'Maria@gmail.com', 'estudiante_987654321.jpeg'),
(1011400099, 'Emmanuel', 'Durango Londoño', NULL, '$2y$10$7fSdHaUDV6zd4XiIFpkz1OJJdnWNUqTcH3A.fJzX9YM6UP2S82PVK', 'emmanuel@gmail.com', 'estudiante_1011400099.png'),
(1015069740, 'Fer', 'Corrales Perez', NULL, '$2y$10$g5PdHoOUr.4AndhfMTfrrOSbcHMpnVvs3yjJXqkr8gaZRyzIqn0qi', 'Fer@gmail.com', 'estudiante_1015069740.jpeg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `faltas`
--

CREATE TABLE `faltas` (
  `id_falta` int(11) NOT NULL,
  `id_estudiante` int(11) NOT NULL,
  `id_encargado` int(11) NOT NULL,
  `descripcion` text NOT NULL,
  `descargos` text NOT NULL,
  `firma_estudiante` longblob NOT NULL,
  `firma_encargado` longblob NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `ruta_word` varchar(255) DEFAULT NULL,
  `tipo_falta` varchar(20) DEFAULT NULL,
  `des_falta` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `faltas`
--

INSERT INTO `faltas` (`id_falta`, `id_estudiante`, `id_encargado`, `descripcion`, `descargos`, `firma_estudiante`, `firma_encargado`, `fecha_registro`, `ruta_word`, `tipo_falta`, `des_falta`) VALUES
(34, 987654321, 1011400099, 'hkbnsjkovomsnojgnksngkmshmlm,shl,slñ,hlsmlhmslhkskh sh', 'ahbfaknmfkmalfmklamfkalfkanmkgmla,glamgo,kag,a,lgpag', 0x433a5c78616d70705c6874646f63735c53697374656d615f4469736369706c696e6172696f5c48746d6c5c456e6361726761646f2f2e2e2f2e2e2f646f63756d656e746f732f6669726d61732f6669726d615f3938373635343332315f313736303939353636315f6573742e706e67, 0x433a5c78616d70705c6874646f63735c53697374656d615f4469736369706c696e6172696f5c48746d6c5c456e6361726761646f2f2e2e2f2e2e2f646f63756d656e746f732f6669726d61732f6669726d615f3938373635343332315f313736303939353636315f656e632e706e67, '2025-10-20 16:27:41', 'C:\\xampp\\htdocs\\Sistema_Disciplinario\\Html\\Encargado/../../documentos/generados/falta_987654321_1760995661.docx', 'Falta tipo II', 'La instigación y participación en peleas dentro o fuera de la institución. Igualmente, cuando es identificado por un docente o compañero.'),
(35, 987654321, 1011400099, 'wbjglwkngjkwnkgmwkgnkmwgkmwogowmogmwonmgowogmwg', 'wjubwugniwg', 0x433a5c78616d70705c6874646f63735c53697374656d615f4469736369706c696e6172696f5c48746d6c5c456e6361726761646f2f2e2e2f2e2e2f646f63756d656e746f732f6669726d61732f6669726d615f3938373635343332315f313736303939353637395f6573742e706e67, 0x433a5c78616d70705c6874646f63735c53697374656d615f4469736369706c696e6172696f5c48746d6c5c456e6361726761646f2f2e2e2f2e2e2f646f63756d656e746f732f6669726d61732f6669726d615f3938373635343332315f313736303939353637395f656e632e706e67, '2025-10-20 16:27:59', 'C:\\xampp\\htdocs\\Sistema_Disciplinario\\Html\\Encargado/../../documentos/generados/falta_987654321_1760995679.docx', 'Falta tipo I', 'Generar basura, tirar papeles y uso inadecuado de residuos dentro del aula de clase.'),
(36, 987654321, 1011400099, 'wbjglwkngjkwnkgmwkgnkmwgkmwogowmogmwonmgowogmwg', 'wjubwugniwg', 0x433a5c78616d70705c6874646f63735c53697374656d615f4469736369706c696e6172696f5c48746d6c5c456e6361726761646f2f2e2e2f2e2e2f646f63756d656e746f732f6669726d61732f6669726d615f3938373635343332315f313736303939353638365f6573742e706e67, 0x433a5c78616d70705c6874646f63735c53697374656d615f4469736369706c696e6172696f5c48746d6c5c456e6361726761646f2f2e2e2f2e2e2f646f63756d656e746f732f6669726d61732f6669726d615f3938373635343332315f313736303939353638365f656e632e706e67, '2025-10-20 16:28:06', 'C:\\xampp\\htdocs\\Sistema_Disciplinario\\Html\\Encargado/../../documentos/generados/falta_987654321_1760995686.docx', 'Falta tipo I', 'Generar basura, tirar papeles y uso inadecuado de residuos dentro del aula de clase.'),
(37, 987654321, 1011400099, 'wbjglwkngjkwnkgmwkgnkmwgkmwogowmogmwonmgowogmwg', 'wjubwugniwg', 0x433a5c78616d70705c6874646f63735c53697374656d615f4469736369706c696e6172696f5c48746d6c5c456e6361726761646f2f2e2e2f2e2e2f646f63756d656e746f732f6669726d61732f6669726d615f3938373635343332315f313736303939353639305f6573742e706e67, 0x433a5c78616d70705c6874646f63735c53697374656d615f4469736369706c696e6172696f5c48746d6c5c456e6361726761646f2f2e2e2f2e2e2f646f63756d656e746f732f6669726d61732f6669726d615f3938373635343332315f313736303939353639305f656e632e706e67, '2025-10-20 16:28:10', 'C:\\xampp\\htdocs\\Sistema_Disciplinario\\Html\\Encargado/../../documentos/generados/falta_987654321_1760995690.docx', 'Falta tipo I', 'Generar basura, tirar papeles y uso inadecuado de residuos dentro del aula de clase.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `faltas_tipo_i`
--

CREATE TABLE `faltas_tipo_i` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `faltas_tipo_i`
--

INSERT INTO `faltas_tipo_i` (`id`, `descripcion`) VALUES
(101, 'Fomentar la indisciplina en el aula de clase.'),
(102, 'Llamar a los compañeros por apodos y/o hacer comentarios desagradables de cualquier miembro de la comunidad.'),
(103, 'Utilizar un vocabulario soez e insultos para dirigirse a otros miembros de la comunidad educativa.'),
(104, 'Juegos bruscos y de manos que generen conflicto.'),
(105, 'Situaciones que afecten el normal desarrollo de las actividades académicas.'),
(106, 'Crear falsas alarmas, tendientes a generar pánico colectivo, sin ninguna justificación.'),
(107, 'Dar información distorsionada indisponiendo el hogar, la institución y demás miembros de la comunidad educativa.'),
(108, 'Manifestaciones afectivas propias de la intimidad, de orden privado.'),
(109, 'Presentarse al aula sin el material requerido para las clases.'),
(110, 'Uso de distractores no requerido para la actividad académica y entorpecen el desarrollo de estas.'),
(111, 'Comercialización de artículos o alimentos dentro de la institución.'),
(112, 'Generar basura, tirar papeles y uso inadecuado de residuos dentro del aula de clase.'),
(113, 'Rebeldía o desacato reiterado a las observaciones que se le hacen por alguna situación de convivencia que se presente.'),
(114, 'Utilizar el nombre de la institución sin previa autorización del rector generando riesgos administrativos.'),
(115, 'Lanzar objetos e irrespetar desde la institución a transeúntes, vecinos y vehículos.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `faltas_tipo_ii`
--

CREATE TABLE `faltas_tipo_ii` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `faltas_tipo_ii`
--

INSERT INTO `faltas_tipo_ii` (`id`, `descripcion`) VALUES
(201, 'Incurrir en actos de discriminación por condiciones de origen étnico; discapacidad física y/o cognitiva, mental; diversidades y características culturales.'),
(202, 'Generar o involucrarse en chismes y chistes de mal gusto que vayan en contra de los principios morales, éticos, culturales, raciales, religiosos y políticos que afecten a cualquier miembro de la comunidad educativa.'),
(203, 'Esconder, saquear o tomar sin permiso los implementos y enseres pertenecientes a cualquier miembro de la comunidad educativa como: maletas, billeteras, lapiceros, entre otros.'),
(204, 'Utilizar, publicar o compartir cualquier tipo de material con contenido pornográfico.'),
(205, 'Agredir de palabra y/o de hecho a cualquier miembro de la comunidad educativa que generen daño físico o mental.'),
(206, 'Incurrir en actos de acoso, maltrato, agresión a cualquier miembro de la comunidad educativa a través de las redes sociales y/o aplicaciones móviles (Ciberacoso).'),
(207, 'Utilizar un vocabulario soez para dirigirse a otros miembros de la comunidad educativa.'),
(208, 'Alterar, destruir, falsificar o esconder libros, observadores, registros, informes evaluativos, certificados de estudio, firmas, documentos y otros.'),
(209, 'La instigación y participación en peleas dentro o fuera de la institución. Igualmente, cuando es identificado por un docente o compañero.'),
(210, 'El hurto de objetos, útiles escolares, tareas, dinero a compañeros y personas que laboran en la institución.'),
(211, 'Participar en situaciones que afecten la convivencia pacífica dentro de la institución.'),
(212, 'Difundir información que atente contra el buen nombre de los miembros de la comunidad educativa.'),
(213, 'Resolver conflictos de manera inadecuada desconociendo el conducto regular.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `faltas_tipo_iii`
--

CREATE TABLE `faltas_tipo_iii` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(600) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `faltas_tipo_iii`
--

INSERT INTO `faltas_tipo_iii` (`id`, `descripcion`) VALUES
(301, 'Corrupción de menores (Incluso por otros menores).'),
(302, 'Amenazar a compañeros, profesores, directivos, empleados de la institución o integrantes de la comunidad educativa, dentro o fuera de la institución.'),
(303, 'Agredir a compañeros, profesores, directivos, empleados de la institución o integrantes de la comunidad educativa, dentro o fuera de la institución.'),
(304, 'Portar, exhibir, guardar o utilizar armas o material explosivo de cualquier tipo dentro de la institución o en actividades programadas por la misma, para crear caos y/o hacer daño (Decreto departamental 1423 del 6 de mayo de 1993, artículo 7).'),
(305, 'Las manifestaciones de afecto de carácter erótico o de tinte sexual dentro de la institución.'),
(306, 'Realizar actos vandálicos con fines inmorales o destructivos dentro y fuera de la institución cuando el estudiante se encuentre en actos representativos institucionales.'),
(307, 'Portar, usar, compartir, ofrecer dentro de la institución, sustancias alucinógenas, psicotrópicas que causen adicción o bebidas alcohólicas (Ley 1801 de 2016 Código Nacional de Policía).'),
(308, 'Atentar contra la vida e integridad personal de cualquier miembro de la comunidad educativa, en forma directa o utilizando a terceros.'),
(309, 'La intimidación o extorsión a través de diversos medios informáticos, físicos y/o directos, con la utilización de personas, vinculadas y no vinculadas a la institución.'),
(310, 'Intento de suicidio y/o homicidio dentro de la institución.'),
(311, 'Cualquier acto que de una u otra forma atente contra el derecho a la vida o integridad moral de las personas como: chantaje, atraco y/o lesión a mano armada, aborto, secuestro, sicariato, anónimos, acoso o corrupción de menores.'),
(312, 'Todas aquellas situaciones donde se presente matoneo, bullying y ciberbullying y que traiga como consecuencia intento de suicidio por parte de cualquier miembro de la comunidad educativa.'),
(313, 'Creación al interior de la institución de sectas o grupos que motivan a la ejecución de retos que induzcan al daño físico y psicológico propio y/o de cualquier miembro de la comunidad educativa.'),
(314, 'Acosar, provocar sexualmente a cualquier miembro de la comunidad educativa.'),
(315, 'Abusar, provocar y violentar sexualmente a cualquier miembro de la comunidad educativa.'),
(316, 'Inducir a los compañeros a frecuentar casas de lenocinio (prostitución, drogas, etc).'),
(317, 'Y demás situaciones que ante la ley se consideren como delitos.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_falta`
--

CREATE TABLE `tipo_falta` (
  `id_tipo_falta` int(11) NOT NULL,
  `falta` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_falta`
--

INSERT INTO `tipo_falta` (`id_tipo_falta`, `falta`) VALUES
(100, 'Falta tipo I'),
(200, 'Falta tipo II'),
(300, 'Falta tipo III');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD KEY `fk_admin_faltas` (`id_falta`);

--
-- Indices de la tabla `encargado`
--
ALTER TABLE `encargado`
  ADD PRIMARY KEY (`id_encargado`),
  ADD KEY `fk_encargado_faltas` (`id_falta`);

--
-- Indices de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`id_estudiante`),
  ADD KEY `fk_estudiante_faltas` (`id_falta`);

--
-- Indices de la tabla `faltas`
--
ALTER TABLE `faltas`
  ADD PRIMARY KEY (`id_falta`),
  ADD KEY `id_estudiante` (`id_estudiante`),
  ADD KEY `id_encargado` (`id_encargado`);

--
-- Indices de la tabla `faltas_tipo_i`
--
ALTER TABLE `faltas_tipo_i`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `faltas_tipo_ii`
--
ALTER TABLE `faltas_tipo_ii`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `faltas_tipo_iii`
--
ALTER TABLE `faltas_tipo_iii`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipo_falta`
--
ALTER TABLE `tipo_falta`
  ADD PRIMARY KEY (`id_tipo_falta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `faltas`
--
ALTER TABLE `faltas`
  MODIFY `id_falta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `fk_admin_faltas` FOREIGN KEY (`id_falta`) REFERENCES `faltas` (`id_falta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `encargado`
--
ALTER TABLE `encargado`
  ADD CONSTRAINT `fk_encargado_faltas` FOREIGN KEY (`id_falta`) REFERENCES `faltas` (`id_falta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD CONSTRAINT `fk_estudiante_faltas` FOREIGN KEY (`id_falta`) REFERENCES `faltas` (`id_falta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `faltas`
--
ALTER TABLE `faltas`
  ADD CONSTRAINT `faltas_ibfk_1` FOREIGN KEY (`id_estudiante`) REFERENCES `estudiante` (`id_estudiante`),
  ADD CONSTRAINT `faltas_ibfk_2` FOREIGN KEY (`id_encargado`) REFERENCES `encargado` (`id_encargado`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
