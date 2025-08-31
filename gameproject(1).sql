-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-06-2025 a las 02:35:28
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `gameproject`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id_usuario` int(11) NOT NULL,
  `id_objeto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modulo`
--

CREATE TABLE `modulo` (
  `id_modulo` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `resumen` text NOT NULL,
  `portada` varchar(100) NOT NULL,
  `monedas` int(11) NOT NULL DEFAULT 0,
  `experiencia` int(11) NOT NULL DEFAULT 0,
  `posicion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `modulo`
--

INSERT INTO `modulo` (`id_modulo`, `titulo`, `resumen`, `portada`, `monedas`, `experiencia`, `posicion`) VALUES
(43, 'Cuestionario de preguntas para la UNIDAD 1', 'este es un resumen', 'view/img/modules/68422a9fb5004_3 LOGOS.png', 20, 100, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `problema`
--

CREATE TABLE `problema` (
  `id_problema` int(11) NOT NULL,
  `pregunta` text NOT NULL,
  `opciones` text NOT NULL,
  `tipo` int(11) NOT NULL,
  `respuesta` text NOT NULL,
  `explicacion` text NOT NULL,
  `id_modulo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `problema`
--

INSERT INTO `problema` (`id_problema`, `pregunta`, `opciones`, `tipo`, `respuesta`, `explicacion`, `id_modulo`) VALUES
(41, 'Es una colección de información organizada de forma que un programa de computadora pueda seleccionar rápidamente los fragmentos de datos.', 'Información~Gestor Base de Datos~Base de Datos~Entidades', 0, '3', 'Una base de datos es como un archivo o almacén digital muy bien organizado. Imagina una biblioteca donde los libros (los datos) están perfectamente ordenados para que una computadora pueda encontrar cualquier información que necesites de forma casi instantánea.', 43),
(42, '(SGDB o DBMS), son aplicaciones que permiten a los usuarios definir, crear y mantener la base de datos además de proporcionar un acceso controlado a la misma.', 'Sistema Gestor de Información~Sistema Gestor de Base de Datos~Sistema Gestor de Recurso Informático~Sistema Gestor de Base de Entidades', 0, '2', 'Un Sistema Gestor de Base de Datos (SGBD) es el software o programa que actúa como intermediario entre tú y tu base de datos. Es como el bibliotecario que te ayuda a añadir, buscar o modificar los libros (datos) y se asegura de que solo las personas autorizadas tengan acceso. Ejemplos famosos son MySQL, Oracle o SQL Server.', 43),
(43, 'Componentes de una Base de Datos', 'Hardware, Teclado y datos~Hardware, Software y Datos~Hardware, Software y Entidades~Mouse, Software y Datos', 0, '2', 'Para que un sistema de base de datos funcione, se necesitan tres componentes esenciales: el Hardware (los componentes físicos como la computadora y los discos duros), el Software (el programa gestor) y los Datos (la información que se almacena).', 43),
(44, '¿Qué significa lenguaje DDL?', 'Lenguaje de Manipulación de Datos~Lenguaje de Definición de Demográficos~Lenguaje de Definición de Datos~Lenguaje de Definición de Diseño', 0, '3', 'DDL (por sus siglas en inglés, Data Definition Language) es el lenguaje que se usa para construir y definir la estructura de una base de datos. Es como usar los planos para crear el esqueleto de un edificio (las tablas y sus columnas) antes de empezar a meter los muebles (los datos).', 43),
(45, 'Es un conjunto organizado de datos procesados, que constituyen un mensaje que cambia el estado de conocimiento del sujeto o sistema que recibe dicho mensaje.', 'Información~Base de Datos~Valores~Datos', 0, '1', 'La información son datos que ya han sido ordenados y procesados para que tengan un significado útil. Por ejemplo, \"42\" es un dato; \"la edad del empleado es 42 años\" es información.', 43),
(46, 'La persona que tiene este control central sobre el sistema de base de datos se llama administrador de la base de datos (ABD).', 'Verdadero~Falso', 0, '1', 'El Administrador de la Base de Datos (conocido como DBA o ABD) es la persona con la máxima responsabilidad sobre la base de datos. Se encarga de su gestión, mantenimiento, rendimiento y seguridad.', 43),
(47, '¿Qué significan las siglas del lenguaje de base de datos DML?', 'Lenguaje de Manipulación de Derechos~Lenguaje de Manipulación de Datos~Lenguaje de Modelo de Datos~Lenguaje de Monitor de Datos', 0, '2', 'DML (por sus siglas en inglés, Data Manipulation Language) es el lenguaje que se usa para trabajar con los datos que ya están guardados. Permite realizar acciones como consultar, insertar, modificar y eliminar registros en la base de datos.', 43),
(48, 'Al estado que presenta una base de datos en un tiempo dado. Veámoslo como una fotografía que tomamos de la base de datos en un tiempo t, después de que transcurre el tiempo t la base de datos ya no es la misma.', 'Instancia~Esquema~Valores~Datos', 0, '1', 'Una \"instancia\" es como una foto instantánea de todos los datos que hay en una base de datos en un momento preciso.  Como los datos pueden cambiar en cualquier momento, la instancia de las 10:00 AM será diferente a la de las 10:01 AM.', 43),
(49, 'La información sin los cuidados debidos ha dado lugar a un fenómeno llamado...', 'Polución de la información~Análisis de Datos~Concepto de Entidades~Basura Informática', 0, '1', 'La \"polución de la información\" se refiere al exceso de datos incorrectos, irrelevantes o de baja calidad que \"contaminan\" la información útil, dificultando la toma de decisiones y la obtención de conocimiento real.', 43),
(50, 'Cualidades de la información', 'Precisión, Coherente, Plenitud, Significado e Integridad.~Precisión, Oportunidad, Plenitud, Significado e Integridad.~Inferencia, Oportunidad, Plenitud, Significado e Integridad.~Precisión, Oportunidad, Plenitud, Significado y Veracidad.', 0, '4', 'Para que la información sea de alta calidad, debe cumplir con varias cualidades: ser precisa (correcta), oportuna (disponible cuando se necesita), plena (completa), tener significado (ser relevante) y ser veraz (verdadera).', 43),
(51, 'Elementos de un sistema de información', 'Información, Equipo de Cómputo, Bases de datos y Recurso Humano~Información, Equipo de Cómputo, Programas y Recurso Humano~Datos, Equipo de Cómputo, Programas y Recurso Humano~Información, Equipo de Cómputo, Programas y Hardware.', 0, '2', 'Un sistema de información completo no es solo tecnología. Se compone de la información, el equipo de cómputo (hardware), los programas (software) y el recurso humano (las personas que lo diseñan, operan y utilizan).', 43),
(52, 'Las base de datos manejan dos lenguajes: DDL y DNL.', 'Verdadero~Falso', 0, '2', 'Las bases de datos manejan principalmente dos lenguajes: DDL (Lenguaje de Definición de Datos) y DML (Lenguaje de Manipulación de Datos). \"DNL\" no es un lenguaje estándar en este contexto.', 43),
(53, 'Es una representación simbólica (numérica, alfabética, algorítmica, espacial, etc.) de un atributo o variable cuantitativa o cualitativa.', 'Entidad~Información~Gestor de Base de Datos~Dato', 0, '4', 'Un \"dato\" es la pieza de información más básica, en su forma cruda. Por ejemplo, el número \"25\", la palabra \"Juan\" o la fecha \"01/01/2024\" son datos individuales.', 43),
(54, 'Niveles de abstracción de base de datos: Nivel Conceptual: Este esquema oculta los detalles de las estructuras de almacenamiento y se concentra en describir entidades, atributos, relaciones, operaciones de los usuarios y restricciones.', 'Verdadero~Falso', 0, '1', 'El nivel conceptual es un nivel de diseño que se enfoca en el \"qué\": qué información se guarda y cómo se relaciona, sin entrar en los detalles técnicos de \"cómo\" se almacena físicamente en el ordenador.', 43),
(55, 'Son profesionales informáticos que escriben programas de aplicación.', 'Normales~Sofisticados~Especializados~Programador de aplicaciones', 0, '4', 'El \"programador de aplicaciones\" es el profesional de la informática que crea los programas y las interfaces (pantallas, botones, etc.) que los usuarios normales utilizan para interactuar con la base de datos de forma sencilla.', 43),
(56, '¿Son las siguientes, funciones para el Sistema Gestor de Base de Datos?: Crear y definir la estructura, introducir y manipular datos, permitir el almacenamiento seguro y controlar el acceso concurrente de usuarios.', 'Verdadero~Falso', 0, '1', 'todas esas son funciones clave de un SGBD: permite definir la estructura (con DDL), manipular los datos (con DML), asegurar el almacenamiento a largo plazo y gestionar que muchos usuarios puedan acceder a la vez sin crear conflictos.', 43),
(57, 'Son usuarios sofisticados que escriben aplicaciones de bases de datos especializadas que no son adecuadas en el marco de procesamiento de datos tradicional (por ejemplo, para audio, voz o gráficos).', 'Normales~Sofisticados~Especializados~Programador de aplicaciones', 0, '3', 'Los usuarios \"especializados\" son expertos que trabajan con tipos de datos no convencionales, como archivos de audio, video, mapas o datos científicos. Crean aplicaciones muy específicas para manejar esta información compleja.', 43),
(58, 'Es la descripción lógica de la base de datos, proporciona los nombres de las entidades y sus atributos especificando las relaciones que existen entre ellos. No cambia, lo que varían son los datos, y con esto tenemos una nueva instancia.', 'Esquema~Valores~Instancia~Datos', 0, '1', 'El \"esquema\" es el plano o la arquitectura de la base de datos. Define la estructura: cómo se llaman las tablas, qué columnas tienen y cómo se conectan. Esta estructura es estable, mientras que los datos que contiene (la instancia) cambian constantemente.', 43),
(59, 'Es un conjunto de elementos informáticos que interactúan entre sí con el fin de apoyar las actividades de una empresa o negocio.', 'Sistema de Entidades~Sistema de Base de Datos~Sistema de Entidades~Sistema de Información', 0, '4', 'Un \"Sistema de Información\" es un concepto amplio que incluye todos los componentes (personas, procesos, hardware, software y datos) que una empresa utiliza para gestionar su información y apoyar sus operaciones.', 43),
(60, 'Son usuarios no sofisticados que interactúan con el sistema mediante la invocación de alguno de los programas de aplicación permanentes que se ha escrito previamente.', 'Sofisticados~Normales~Especializados~Programador de aplicaciones', 0, '2', 'Los usuarios \"normales\" (o finales) son la mayoría de las personas. Usan la base de datos a través de interfaces amigables como una página web, una aplicación móvil o un cajero automático, sin necesidad de saber comandos técnicos.', 43),
(61, 'Niveles de abstracción de una Base de Datos', 'Primer Nivel, Segundo Nivel y Tercer Nivel.~Interno, Coherente y Externo~Bajo, Medio y Externo~Interno, Conceptual y Externo', 0, '2', 'Para simplificar su complejidad, las bases de datos se ven desde tres niveles de detalle (abstracción):\n\n    Nivel Interno: El más técnico, describe cómo se almacenan los datos físicamente.\n    Nivel Conceptual: Una vista unificada que describe qué datos se guardan y sus relaciones.\n    Nivel Externo: Las diferentes vistas que se muestran a los distintos usuarios o aplicaciones, mostrando solo lo que necesitan ver.', 43),
(62, 'Interactúan con el sistema sin programas escritos. En su lugar, ellos forman sus consultas en un lenguaje de consulta de bases de datos.', 'Normales~Especializados~Sofisticados~Programador de aplicaciones', 0, '3', 'Los usuarios \"sofisticados\" son personas con conocimientos técnicos (como analistas de datos o administradores) que pueden \"hablar\" directamente con la base de datos usando un lenguaje como SQL para hacer consultas complejas y obtener la información que necesitan, sin usar una aplicación intermediaria', 43),
(63, 'Se puede definir como la capacidad para modificar el esquema en un nivel del sistema sin tener que modificar el esquema del nivel inmediato superior.', 'Independencia de los datos~Sistema Gestor de Base de Datos~Modelado de los datos~Instancias y Esquemas', 0, '1', 'La \"independencia de los datos\" es esta cualidad clave que permite hacer cambios en un nivel (por ejemplo, el almacenamiento físico) sin obligar a cambiar los niveles superiores (la lógica de los programas o las vistas de los usuarios).', 43),
(64, 'Es un conjunto de conceptos que pueden servir para describir la estructura de una base de datos.', 'Manejo de la Información~Modelo de base de datos~Independencia de datos~Gestor de Base de Datos', 0, '2', 'Un \"modelo de datos\" es el conjunto de reglas y conceptos que se utilizan como guía para diseñar una base de datos. Es como la teoría o el estilo (ej. relacional, jerárquico) que se elige antes de empezar a construir.', 43),
(65, 'Un LMD es un lenguaje que permite a los usuarios acceder o manipular los datos. Se divide en dos tipos: procedimentales (el usuario especifica el qué y el cómo) y declarativos (el usuario solo especifica el qué).', 'Verdadero~Falso', 0, '1', 'Un Lenguaje de Manipulación de Datos (LMD o DML) se divide en esos dos tipos. Los declarativos, como SQL, son más sencillos porque basta con decir qué se quiere, sin detallar los pasos para conseguirlo', 43),
(66, 'Niveles de abstracción de base de datos: \"Nivel Externo: Este esquema se especifica mediante un modelo físico y describe todos los detalles para el almacenamiento de la base de datos, así como los métodos de acceso.\"', 'Verdadero~Falso', 0, '2', 'El Nivel Externo, en realidad, se refiere a las vistas individuales de la base de datos que se le presentan a cada usuario o aplicación, mostrando solo la parte de los datos que son relevantes para ellos.', 43),
(67, 'La independencia de datos se clasifica en...', 'Independencia de hardware y software~Independencia de consulta y actualización~Independencia de usuario y sistema~Independencia física y lógica', 0, '4', 'La independencia de datos es la capacidad de modificar una parte del sistema de base de datos sin afectar a las demás.\n\nIndependencia Física: Permite cambiar el hardware o el almacenamiento (ej. cambiar un disco duro) sin que los programas que usan la base de datos se vean afectados.\n\nIndependencia Lógica: Permite cambiar la estructura conceptual (ej. añadir una nueva columna a una tabla) sin tener que modificar las vistas o programas que no usan esa nueva columna.', 43);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `progreso`
--

CREATE TABLE `progreso` (
  `id_usuario` int(11) NOT NULL,
  `id_modulo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `progreso`
--

INSERT INTO `progreso` (`id_usuario`, `id_modulo`) VALUES
(22, 43);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `puntaje`
--

CREATE TABLE `puntaje` (
  `id_puntaje` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `monedas` int(11) NOT NULL DEFAULT 0,
  `experiencia` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `puntaje`
--

INSERT INTO `puntaje` (`id_puntaje`, `id_usuario`, `monedas`, `experiencia`) VALUES
(8, 22, 20, 100);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tienda`
--

CREATE TABLE `tienda` (
  `id_objeto` int(11) NOT NULL,
  `tipo` int(11) NOT NULL,
  `contenido` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `correo` varchar(100) NOT NULL,
  `password` varchar(500) NOT NULL,
  `rol` int(11) NOT NULL DEFAULT 0,
  `icono` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `apellido`, `usuario`, `status`, `correo`, `password`, `rol`, `icono`) VALUES
(1, 'angel', 'ruiz', 'angelruiz', 1, 'angeladrianruizpaez@gmail.com', '$2y$10$c3ThQQw.lNXj5r3oWCyvSOg0q5m/RSE4lBDfa.ww5UeNctWEhvp4W', 1, 'img/icons/default.png'),
(17, 'jorge', 'martinez', 'jorgemartinez', 1, 'jorgemartinez@gmail.com', '$2y$10$WN/1HHPEyDlDzLe9U8i4vO3eQQmy6O9r7UNlmJmiwBJnRJgmC27ay', 1, 'img/tienda/perfil/item_684222f42bcee_bastien-guevel-jolyne-stone-free.jpg'),
(22, 'jorge', 'martinez', 'jorge_martinez', 1, 'jorge@gmail.com', '$2y$10$RxWwHExrT2xNEeS1uFU6leeu3FpCqYENMW2DEOvPO2Kd3i5xHkOtW', 0, 'img/icons/default.png');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `modulo`
--
ALTER TABLE `modulo`
  ADD PRIMARY KEY (`id_modulo`);

--
-- Indices de la tabla `problema`
--
ALTER TABLE `problema`
  ADD PRIMARY KEY (`id_problema`);

--
-- Indices de la tabla `puntaje`
--
ALTER TABLE `puntaje`
  ADD PRIMARY KEY (`id_puntaje`);

--
-- Indices de la tabla `tienda`
--
ALTER TABLE `tienda`
  ADD PRIMARY KEY (`id_objeto`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `modulo`
--
ALTER TABLE `modulo`
  MODIFY `id_modulo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de la tabla `problema`
--
ALTER TABLE `problema`
  MODIFY `id_problema` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT de la tabla `puntaje`
--
ALTER TABLE `puntaje`
  MODIFY `id_puntaje` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `tienda`
--
ALTER TABLE `tienda`
  MODIFY `id_objeto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
