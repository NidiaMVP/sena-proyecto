-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-10-2025 a las 23:31:06
-- Versión del servidor: 10.4.6-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dc`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destacada`
--

CREATE TABLE `destacada` (
  `id_destacada` int(11) NOT NULL,
  `estado` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `destacada`
--

INSERT INTO `destacada` (`id_destacada`, `estado`) VALUES
(1, 'si'),
(2, 'no');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_venta`
--

CREATE TABLE `detalle_venta` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) DEFAULT NULL,
  `id_gorra` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `costo` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `detalle_venta`
--

INSERT INTO `detalle_venta` (`id_detalle`, `id_venta`, `id_gorra`, `cantidad`, `stock`, `costo`) VALUES
(1, 1, 1, 6, 26, 240000),
(2, 2, 2, 3, 53, 120000),
(3, 3, 2, 2, 50, 80000),
(4, 3, 6, 2, 140, 110000),
(5, 4, 67, 67, 67, 2010000),
(6, 5, 54, 56, 56, 5040000),
(7, 5, 72, 4, 78, 120000),
(8, 6, 8, 6, 76, 288000),
(9, 7, 12, 2, 112, 100000),
(10, 8, 48, 1, 54, 34000),
(11, 8, 72, 1, 74, 30000),
(12, 8, 64, 2, 78, 560000),
(13, 9, 8, 4, 70, 192000),
(14, 9, 49, 8, 87, 1040000),
(15, 10, 48, 5, 53, 170000),
(16, 10, 45, 23, 65, 6900000),
(17, 11, 49, 1, 79, 130000),
(18, 12, 48, 1, 48, 34000),
(19, 12, 49, 2, 78, 260000),
(20, 13, 43, 1, 68, 90000),
(21, 14, 13, 1, 151, 41000),
(22, 15, 56, 2, 87, 80000),
(23, 15, 13, 2, 150, 82000),
(24, 16, 43, 1, 67, 90000),
(25, 17, 66, 4, 87, 1120000),
(26, 18, 47, 1, 56, 45000),
(27, 19, 72, 20, 73, 600000),
(28, 20, 25, 2, 51, 80000),
(29, 21, 45, 1, 42, 300000),
(30, 22, 75, 1, 46, 30000),
(31, 23, 12, 1, 110, 50000),
(32, 24, 12, 1, 109, 50000),
(33, 24, 55, 1, 58, 40000),
(34, 25, 12, 1, 108, 50000),
(35, 26, 69, 3, 78, 90000),
(36, 27, 36, 1, 67, 45000),
(37, 28, 48, 1, 47, 34000),
(38, 29, 45, 5, 41, 1500000),
(39, 29, 42, 5, 87, 400000),
(40, 29, 44, 7, 67, 280000),
(41, 30, 48, 3, 46, 102000),
(42, 31, 45, 1, 36, 300000),
(43, 32, 45, 2, 35, 600000),
(44, 33, 15, 2, 178, 106000),
(45, 34, 48, 4, 43, 136000),
(46, 34, 1, 2, 34, 80000);

--
-- Disparadores `detalle_venta`
--
DELIMITER $$
CREATE TRIGGER `descontar` AFTER INSERT ON `detalle_venta` FOR EACH ROW BEGIN
    UPDATE gorra
    SET gorra_stock = gorra_stock - NEW.cantidad
    WHERE id_gorra = NEW.id_gorra;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gorra`
--

CREATE TABLE `gorra` (
  `id_gorra` int(11) NOT NULL,
  `gorra_nombre` varchar(255) COLLATE utf8_spanish_ci NOT NULL,
  `gorra_descp` varchar(255) COLLATE utf8_spanish_ci NOT NULL,
  `gorra_color` varchar(255) COLLATE utf8_spanish_ci NOT NULL,
  `gorra_imagen` varchar(255) COLLATE utf8_spanish_ci NOT NULL,
  `gorra_stock` int(11) NOT NULL,
  `gorra_precio` decimal(10,2) NOT NULL,
  `gorra_descuento` decimal(11,0) NOT NULL DEFAULT 0,
  `id_talla` int(11) NOT NULL,
  `id_silueta` int(11) NOT NULL,
  `id_marca` int(11) NOT NULL,
  `id_destacada` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `gorra`
--

INSERT INTO `gorra` (`id_gorra`, `gorra_nombre`, `gorra_descp`, `gorra_color`, `gorra_imagen`, `gorra_stock`, `gorra_precio`, `gorra_descuento`, `id_talla`, `id_silueta`, `id_marca`, `id_destacada`) VALUES
(1, 'Boina Militar', 'Boina clásica de color negro, elaborada con un tejido suave y flexible.', 'Negro', 'uploads/Boina 1.webp', 32, 40000.00, 30, 2, 5, 10, 2),
(2, 'Boina Sueca', 'Boina de color rojo vibrante, confeccionada con un material cálido y afelpado.', 'Rojo', 'uploads/Boina 2.webp', 48, 40000.00, 5, 2, 2, 6, 2),
(3, 'Boina Casual', 'Boina negra de la marca Kangol presenta un diseño moderno y estilizado, elaborado con materiales de alta calidad.', 'Azul', 'uploads/Boina 3.webp', 48, 50000.00, 0, 2, 4, 5, 2),
(4, 'Boina Moderna', 'Boina azul marino, que combina la elegancia clásica con un toque refinado.', 'Azul', 'uploads/Boina 4.jpg', 54, 45000.00, 0, 1, 3, 4, 2),
(5, 'Boina Antigua', 'Boina tipo flat cap o gorra plana, de color azul marino y diseño estructurado.', 'Azul', 'uploads/Boina 5.jpg', 69, 43000.00, 0, 2, 6, 11, 2),
(6, 'Boina Campestre', 'Boina tipo flat cap en tono gris claro destaca por su diseño limpio y minimalista.', 'Gris', 'uploads/Boina 6.jpg', 138, 55000.00, 0, 2, 3, 9, 2),
(7, 'Boina Militar', 'Boina militar de color verde oliva presenta un diseño robusto y funcional.', 'Verde', 'uploads/Boina 7.webp', 120, 45000.00, 0, 2, 6, 7, 1),
(8, 'Boina Elegante', 'Boina tipo newsboy en tono azul marino está confeccionada con una mezcla de lana que le otorga calidez y textura.', 'Azul', 'uploads/Boina 8.webp', 66, 48000.00, 0, 1, 5, 9, 2),
(9, 'Boina Marron', 'Boina clásica y versátil, confeccionada generalmente en lana o fieltro.', 'Cafe', 'uploads/Boina 9.webp', 130, 40000.00, 0, 2, 4, 9, 2),
(10, 'Boina Colegial', 'Boina redonda y ajustada a la cabeza con un aire clásico, mientras que el color verde aporta frescura y un toque original.', 'Verde', 'uploads/Boina 10.webp', 81, 52000.00, 50, 2, 6, 9, 2),
(11, 'Boina Veterana', 'Boina clásica y sobria que se adapta fácilmente a distintos estilos, desde lo casual hasta lo sofisticado.', 'Negro', 'uploads/Boina 11.jpg', 143, 60000.00, 0, 2, 4, 10, 2),
(12, 'Boina Medieval', 'Boina de tono profundo que aporta elegancia y un estilo discreto pero distintivo.', 'Verde', 'uploads/Boina 12.avif', 107, 50000.00, 0, 1, 2, 14, 2),
(13, 'Boina Playera', 'Boina de playa, un accesorio alegre y llamativo, ideal para los días soleados.', 'Amarillo', 'uploads/Boina 13.png', 148, 41000.00, 0, 1, 3, 12, 2),
(14, 'Boina Afeminada', 'Boina redonda y comoda para el usuario. Con retoques en cuero y un tono marron.', 'Cafe', 'uploads/Boina 14.avif', 88, 45000.00, 0, 2, 3, 9, 2),
(15, 'Boina Hogareña', 'Boina medio redonda, tipo gorra, con acabados en vinotinto y detalles en tela cocidos.', 'Vino Tinto', 'uploads/Boina 15.avif', 176, 53000.00, 10, 2, 3, 11, 2),
(16, 'Boina Frances', 'Boina discreta color crema, con toques suaves de lana y acabados en cuero', 'Beige', 'uploads/Boina 16.avif', 136, 50000.00, 0, 2, 5, 3, 2),
(17, 'Boina Lanuda', 'Boina suave y comoda, hecha con lana de la mas alta calidad y bordes cocidos.', 'Beige', 'uploads/Boina 17.jpg', 147, 46000.00, 0, 2, 4, 5, 1),
(18, 'Boina Vacacional', 'Boina con estilo fresco y relajado, ideal para uso diaro con acabados en tela fina.', 'Blanco', 'uploads/Boina 18.webp', 100, 45000.00, 25, 2, 5, 8, 2),
(19, 'Boina Nevada', 'Boina Casual y resaltante, con material fino y un diseño redondeado.', 'Verde', 'uploads/Boina 19.png', 102, 40000.00, 0, 2, 5, 6, 2),
(20, 'Boina Loca', 'Boina con aspecto elegante y casual, con acabados en tela y formas cuadradas.', 'Cafe', 'uploads/Boina 20.webp', 114, 50000.00, 0, 2, 3, 6, 2),
(21, 'Boina Guerrera', 'Boina hecha para soldados, con un acabado rojo intenso y una etiqueta pequeña.', 'Rojo', 'uploads/Boina 21.jpg', 130, 58000.00, 0, 2, 8, 13, 2),
(22, 'Boina Bohemia', 'Boina especial, con un diseño redondeado y con un acabado en cuero.', 'Vino Tinto', 'uploads/Boina 22.webp', 59, 46000.00, 0, 2, 5, 8, 2),
(23, 'Boina Plomera', 'Boina elegante y llamativa, con diseño esbelto y un material de alta calidad.', 'Rojo', 'uploads/Boina 23.webp', 118, 50000.00, 0, 1, 4, 7, 2),
(24, 'Boina Vintage', 'Boina corriente y bonita ante la vista, con diseño redondo y estable.', 'Azul', 'uploads/Boina 24.jpg', 130, 50000.00, 0, 1, 7, 3, 2),
(25, 'Boina Extrangera', 'Boina con un diseño mas atrevido, con colores combinables y forma recta y firme.', 'Azul', 'uploads/Boina 25.webp', 49, 40000.00, 0, 1, 5, 8, 1),
(26, 'Boina Campestre', 'Boina con diseño particular y con lineas llamativas, hecha con cuero y tela fina.', 'Beige', 'uploads/Boina 26.avif', 59, 46000.00, 0, 1, 2, 1, 2),
(27, 'Boina Campesina', 'Boina con diseño discreto y ajustable a cualquier ocasion, comoda y acolchada.', 'Azul', 'uploads/Boina 27.avif', 145, 45000.00, 0, 2, 3, 6, 2),
(28, 'Boina Espia', 'Boina con un diseño Robusto y redondo, ideal para cualquier tipo de ropa y dia.', 'Gris', 'uploads/Boina 28.jpg', 130, 48000.00, 0, 1, 8, 4, 2),
(29, 'Boina Hawaiana', 'Boina Robusta con un color elegante y discreto, con acabados en lana y cuero.', 'Beige', 'uploads/Boina 29.jpg', 74, 47000.00, 0, 2, 3, 9, 2),
(30, 'Boina Misteriosa', 'Boina hecha para ocaciones especiales, con intension de llamar la atencion y lucir atractiv@.', 'Negro', 'uploads/Boina 30.jpeg', 174, 54000.00, 0, 2, 2, 10, 2),
(31, 'Boina Montañera', 'Boina con diseño ligero y fresco, cuenta con cuerdas y materiales finos.', 'Celeste', 'uploads/Boina 31.webp', 101, 44000.00, 0, 1, 3, 8, 2),
(32, 'Boina Solar', 'Boina simple pero elegante, hecha con lana y cuero de alta calidad.', 'Celeste', 'uploads/Boina 32.webp', 27, 45000.00, 0, 2, 4, 12, 1),
(33, 'Boina Nocturna', 'Boina hecha para destacar y lucir, con materiales de alta calidad y diseño robusto.', 'Gris', 'uploads/Boina 33.jpg', 173, 51000.00, 0, 1, 5, 4, 2),
(34, 'Boina Luminicente', 'Boina comoda con acabados elegantes, hecha con cuero y algodon.', 'Verde', 'uploads/Boina 34.webp', 87, 48000.00, 0, 2, 3, 10, 1),
(35, 'Boina Nubecina', 'Boina femenina con acabados fluorecentes, hecha con lana de oveja de forma circular.', 'Rosado', 'uploads/Boina 35.jpg', 29, 40000.00, 0, 1, 6, 1, 2),
(36, 'Boina Glamurosa', 'Boina hecha para destacar, con acabados brillantes e intensos, hecha con tela de fina calidad.', 'Rosado', 'uploads/Boina 36.jpg', 66, 45000.00, 0, 1, 2, 12, 2),
(37, 'Boina Alucinante', 'Boina con un color intenso, hecha para un dia soleado y para atraer, hecha con cuero y lana', 'Morado', 'uploads/Boina 37.webp', 58, 41000.00, 0, 2, 4, 10, 2),
(38, 'Boina Juvenil', 'Boina hecha para los nueva escuela, con acabados finos y texturas satisfactorias a la vista.', 'Verde', 'uploads/Boina 38.webp', 150, 50000.00, 0, 1, 7, 4, 2),
(39, 'Boina Luminica', 'Boina elegante y versatil para cualquier prenda, hecha con lana y cuero.', 'Verde', 'uploads/Boina 39.jpg', 76, 49000.00, 0, 2, 5, 5, 2),
(40, 'Boina Tendedera', 'Boina versatil y comoda para cualquier dia, hecha con algodon y cuero.', 'Azul', 'uploads/Boina 40.jpeg', 49, 48000.00, 0, 1, 2, 14, 2),
(41, 'Gorra', 'gorra blanca adidas', 'Blanco', 'uploads/adidas.jfif', 40, 70.00, 0, 2, 7, 3, 2),
(42, 'Gorra B ', 'Gorra B tipo redonda negra', 'Negro', 'uploads/b negra.webp', 82, 80000.00, 0, 2, 1, 1, 2),
(43, 'Gorra B roja', 'Gorra B roja tipo plana ', 'Rojo', 'uploads/b roja.jpg', 66, 90000.00, 0, 2, 1, 1, 2),
(44, 'Gorra bob esponja ', 'Gorra de bob esponja aguamarina ', 'Azul', 'uploads/bob esponja.jpg', 4, 40000.00, 0, 1, 1, 11, 2),
(45, 'Gorra Botimont', 'Gorra botimont del pato lucas negra ', 'Negro', 'uploads/botimont store.webp', 33, 300000.00, 0, 2, 1, 11, 1),
(46, 'Gorra cherry', 'Gorra de cerezas rosada tipo redonda', 'Rosado', 'uploads/cherry rosada.jpg', 45, 30000.00, 0, 2, 1, 9, 2),
(47, 'Gorra Dino', 'Gorra negra con estampado de dinosaurios', 'Negro', 'uploads/dinosauri niños.jpg', 55, 45000.00, 0, 1, 1, 13, 2),
(48, 'Gorra disney', 'Gorra rosada de disney con estampado de encanto', 'Rosado', 'uploads/encanto niños.jpg', 39, 34000.00, 0, 1, 1, 11, 2),
(49, 'Gorra goergetown', 'Gorra de tres colores con estapado de perro pitbull', 'Azul', 'uploads/georgetown.jpg', 76, 130000.00, 0, 2, 1, 9, 2),
(50, 'Gorra goorin', 'Gorra para sol con un estampado de cook ', 'Negro', 'uploads/goorin cock.jpg', 69, 30000.00, 0, 2, 1, 10, 2),
(51, 'Gorra Goorin', 'Gorra negra con estampado de panther para sol', 'Negro', 'uploads/goorin panther.jpg', 68, 30000.00, 0, 2, 1, 1, 2),
(52, 'Gorra NY negra ', 'gorra ny negra tipo redonda ', 'Negro', 'uploads/gorra n azuloscura.jpg', 89, 90000.00, 0, 2, 1, 1, 2),
(53, 'Gorra ny negra plana ', 'Gorra NY tipo plana color negro', 'Negro', 'uploads/gorra n negra.jpg', 78, 90000.00, 0, 2, 1, 1, 2),
(54, 'Gorra NY roja', 'Gorra NY roja tipò plana ', 'Rojo', 'uploads/gorra n roja.jpg', 0, 90000.00, 0, 2, 1, 1, 2),
(55, 'Gorra loa angeles', 'Gorra de jean beige', 'Beige', 'uploads/jean cafe.jpg', 57, 40000.00, 0, 2, 1, 1, 2),
(56, 'Gorra esy', 'Gorra de jean gris ', 'Gris', 'uploads/jean.webp', 85, 40000.00, 0, 2, 1, 1, 2),
(57, 'Gorra Jordan', 'Gorra jordan 23 azul claro tipo plana ', 'Azul', 'uploads/jordan 23 azul.jfif', 98, 130000.00, 0, 2, 1, 13, 1),
(58, 'Gorra Jordan', 'Gorra jordan 23 roja tipo plana', 'Rojo', 'uploads/jordan 23 roja.jfif', 67, 130000.00, 0, 2, 1, 13, 2),
(59, 'Gorra jordan', 'Gorra jordan clasica negra tipo plana ', 'Negro', 'uploads/jordan negra.jpeg', 67, 130000.00, 0, 2, 1, 13, 2),
(60, 'Gorra Jordan', 'Gorra jordan clasica roja tipo redonda ', 'Rojo', 'uploads/jordan roja.webp', 78, 120000.00, 0, 2, 1, 13, 2),
(61, 'Gorra LA', 'gorra LA azul oscura tipo plana ', 'Azul', 'uploads/lA azul oscuro.jpg', 45, 150000.00, 0, 2, 1, 6, 2),
(62, 'Gorra LA', 'Gorra LA beige con rosado tipo plana ', 'Rosado', 'uploads/la beige.jpg', 67, 140000.00, 0, 2, 1, 10, 2),
(63, 'Gorra LA ', 'gorra LA morada tipo redonda', 'Morado', 'uploads/la morada.jfif', 87, 140000.00, 0, 2, 1, 10, 2),
(64, 'Gorra vieja guardia', 'gorra vieja guardia con estampado de los luney toons tipo plana ', 'Negro', 'uploads/loonettunes negra.webp', 76, 280000.00, 0, 2, 1, 1, 2),
(65, 'Gorra lonnry toons', 'gorra blanca con negro con estampado de los luney toons tipo plana', 'Blanco', 'uploads/looney tunes blanca.webp', 78, 280000.00, 0, 2, 1, 1, 2),
(66, 'Gorra looney toons', 'gorra con estampado de looney toons beige tipo plana ', 'Beige', 'uploads/looneytunes.webp', 83, 280000.00, 0, 2, 1, 1, 2),
(67, 'Gorra Mario bross', 'Gorra para niños con estampado de Mario bross azul con rojo', 'Azul', 'uploads/mario niños.jpg', 0, 30000.00, 0, 2, 1, 1, 2),
(68, 'Gorra vieja guardia', 'Gorra de matrimonio vieja guardia negra con rojo tipo plana', 'Rojo', 'uploads/matrimonio roja.webp', 78, 280000.00, 0, 2, 1, 1, 1),
(69, 'Gorra Minecraft', 'Gorra de Minecraft para niños verde con estampado', 'Verde', 'uploads/minecraft niños.webp', 75, 30000.00, 0, 1, 1, 1, 2),
(70, 'Gorra Mini Mause', 'Gorra de mini para niños rosada ', 'Rosado', 'uploads/minie niños.jpg', 59, 30000.00, 0, 1, 1, 1, 2),
(71, 'Gorra My little pony', 'gorra de my little pony color arcoiris para niños', 'Rosado', 'uploads/my little pony arcoiris.webp', 68, 30000.00, 0, 1, 1, 1, 2),
(72, 'Gorra My Little Pony ', 'Gorra de Twilght con su estampado para niños morada', 'Morado', 'uploads/my little pony.jpg', 53, 30000.00, 0, 1, 1, 1, 2),
(73, 'Gorra nike', 'Gorra nike negra tipo redonda ', 'Negro', 'uploads/nike.avif', 89, 60000.00, 0, 2, 1, 2, 1),
(74, 'Gorra P ', 'Gorra p negra tipo plana ', 'Negro', 'uploads/p negra.webp', 87, 80000.00, 0, 2, 1, 1, 2),
(75, 'Gorra Pokemon', 'Gorra de pokemon go con estampado de pikachu para niños', 'Azul', 'uploads/pokemon niños.jfif', 45, 30000.00, 0, 1, 1, 1, 2),
(76, 'Gorra Puma', 'Gorra puma beige tipo redonda', 'Beige', 'uploads/puma beige.webp', 68, 60000.00, 0, 2, 1, 4, 1),
(77, 'Gorra Puma', 'Gorra puma morada tipo redonda', 'Morado', 'uploads/puma morada.jfif', 56, 60000.00, 0, 2, 1, 4, 1),
(78, 'Gorra puma', 'gorra puma rosada tipo redonda', 'Rosado', 'uploads/puma rosadaa.jpg', 86, 60000.00, 0, 2, 1, 4, 1),
(79, 'Gorra Starter', 'gorra starter negra tipo plana', 'Negro', 'uploads/starter.jpg', 78, 280000.00, 0, 2, 1, 1, 2),
(80, 'Gorra SX', 'gorra SX negra tipo plana ', 'Negro', 'uploads/sx negra.webp', 78, 80000.00, 0, 2, 1, 1, 1),
(81, 'Gorra Warriors', 'Gorra warriors tipo plana vieja guardia con estampado de warriors', 'Azul', 'uploads/warriors.webp', 78, 280000.00, 0, 2, 1, 1, 1),
(82, 'Gorro clasico', 'Gorro azul, con orma redonda', 'Azul', 'uploads/1.png', 46, 25000.00, 0, 2, 1, 1, 1),
(83, 'Gorro Clasico', 'Gorro negro, orma redonda con  estampado de NY', 'Negro', 'uploads/2.png', 23, 35000.00, 0, 2, 1, 1, 1),
(84, 'Gorro Clasico', 'Gorro negro con gris, orma redonda', 'Negro', 'uploads/3.png', 12, 26000.00, 0, 2, 1, 1, 1),
(85, 'Gorro Pescador', 'Gorro estilo pescador ', 'Amarillo', 'uploads/4.png', 31, 40000.00, 0, 2, 1, 1, 1),
(86, 'Gorro Clasico', 'Gorro verde de lana', 'Verde', 'uploads/5.png', 32, 35000.00, 0, 2, 1, 1, 1),
(87, 'Gorro Clasico', 'Gorro negro de lana', 'Negro', 'uploads/6.png', 21, 35000.00, 0, 2, 1, 1, 1),
(88, 'Gorro pescador', 'Gorro pescador, llamativo de formitas', 'Negro', 'uploads/7.png', 12, 28000.00, 0, 2, 1, 1, 1),
(89, 'Gorro Clasico', 'Gorro verde de lana orma grande', 'Verde', 'uploads/8.png', 13, 25000.00, 0, 2, 1, 1, 1),
(90, 'Gorro Clasico', 'Gorro beige de lana', 'Beige', 'uploads/9.png', 56, 35000.00, 0, 2, 1, 1, 1),
(91, 'Gorro Clasico', 'Gorro oscuro de lana', 'Negro', 'uploads/10.png', 31, 40000.00, 0, 2, 1, 1, 1),
(92, 'Gorro Clasico', 'Gorro negro con estampado de New York', 'Negro', 'uploads/11.png', 65, 45000.00, 0, 2, 1, 1, 1),
(93, 'Gorro Clasico', 'Gorro naranja con estampado de New York', 'Naranja', 'uploads/12.png', 45, 40000.00, 0, 2, 1, 1, 1),
(94, 'Gorro Clasico', 'Gorro rojo de lana', 'Rojo ', 'uploads/13.png', 31, 40000.00, 0, 2, 1, 1, 1),
(95, 'Gorro Clasico', 'Gorro beige de lana', 'Beige', 'uploads/14.png', 50, 40000.00, 0, 2, 1, 1, 1),
(96, 'gorra new era', 'gorro cafe pequeño', 'Cafe', 'uploads/15.png', 20, 25000.00, 0, 2, 8, 3, 2),
(97, 'Gorro Clasico', 'Gorro oscuro de lana', 'Negro', 'uploads/16.webp', 74, 30000.00, 0, 2, 1, 1, 1),
(98, 'Gorro Clasico', 'gorro clásico con prenses', 'Cafe', 'uploads/17.webp', 60, 56000.00, 0, 2, 1, 1, 1),
(99, 'Gorro Clasico ', 'Gorro clasico adidas negro', 'Negro', 'uploads/19.avif', 45, 47000.00, 0, 2, 1, 1, 1),
(100, 'Gorro Clasico', 'Gorro oscuro de lana', 'Negro', 'uploads/20.webp', 75, 12000.00, 0, 2, 1, 1, 1),
(101, 'Gorro Clasico Bicolor', 'Gorro azul y gris de lana', 'Azul', 'uploads/21.webp', 82, 34000.00, 0, 2, 1, 1, 1),
(102, 'Gorro Clasico Bicolor', 'gorro gris y azul', 'Gris', 'uploads/22.webp', 54, 37000.00, 0, 2, 1, 1, 1),
(103, 'Gorro Clasico', 'gorro militar pequeño', 'Verde', 'uploads/23.webp', 56, 42000.00, 0, 2, 1, 1, 1),
(104, 'Gorro Clasico', 'gorro con rayas negras', 'Beige', 'uploads/24.webp', 55, 48000.00, 0, 2, 1, 1, 1),
(105, 'Gorro Clasico', 'gorro bicolor chicago', 'Azul', 'uploads/25.webp', 98, 50000.00, 0, 2, 1, 1, 1),
(106, 'Gorro Clasico', 'Gorro oscuro de lana', 'Azul', 'uploads/26.webp', 56, 37500.00, 0, 2, 1, 1, 1),
(107, 'Gorro Clasico', 'Gorro claro de lana', 'Gris', 'uploads/27.webp', 78, 42000.00, 0, 2, 1, 1, 1),
(108, 'Gorro Clasico', 'Gorro claro de lana', 'Blanco', 'uploads/28.webp', 74, 42500.00, 0, 2, 1, 1, 1),
(109, 'Gorro Clasico', 'Gorro claro de lana c', 'Gris', 'uploads/29.webp', 54, 38000.00, 0, 2, 1, 1, 1),
(110, 'Gorro Clasico', 'Gorro verde de lana', 'Verde', 'uploads/30.webp', 56, 40000.00, 0, 2, 4, 5, 2),
(111, 'Gorro Clasico', 'Gorro oscuro de lana new york', 'Gris', 'uploads/31.webp', 65, 39900.00, 0, 2, 1, 1, 1),
(112, 'Gorro Clasico', 'Gorro oscuro de lana ', 'Negro', 'uploads/32.webp', 65, 39900.00, 0, 1, 1, 1, 1),
(113, 'Gorro pescador', 'Gorro pescador, llamativo ', 'Negro', 'uploads/33.webp', 65, 45000.00, 0, 2, 1, 1, 1),
(114, 'Gorro Clasico', 'Gorro claro de lana', 'Azul', 'uploads/34.webp', 54, 54000.00, 0, 2, 1, 1, 1),
(115, 'Gorro Clasico', 'Gorro oscuro de lana Alcón ', 'Negro', 'uploads/35.webp', 58, 46900.00, 0, 2, 1, 1, 1),
(116, 'Gorro Clasico', 'Gorro vino tinto de lana leon', 'Vino Tinto', 'uploads/36.webp', 39, 29900.00, 0, 2, 1, 1, 1),
(117, 'Gorro Clasico', 'Gorro oscuro de lana con rayas negras', 'Azul', 'uploads/37.webp', 78, 35000.00, 0, 2, 1, 1, 1),
(118, 'Gorro Clasico', 'Gorro oscuro de lana', 'Negro', 'uploads/38.webp', 54, 36000.00, 0, 2, 1, 1, 1),
(119, 'Gorro Clasico', 'Gorro oscuro de lana', 'Negro', 'uploads/39.webp', 65, 56000.00, 0, 2, 1, 1, 1),
(120, 'Gorro Clasico', 'Gorro rojo de lana', 'Rojo', 'uploads/40.webp', 0, 45000.00, 0, 2, 1, 1, 1),
(121, 'Gorra', 'gorra de color claro con el logo de puma', 'Beige', 'uploads/puma beige.webp', 34, 56780.00, 0, 1, 3, 14, 1),
(122, 'Boina Casual', 'Boina clásica de color negro, elaborada con un tejido suave y flexible.', 'Negro', 'uploads/Boina 30.jpeg', 345, 78990.00, 0, 2, 7, 8, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marca`
--

CREATE TABLE `marca` (
  `id_marca` int(11) NOT NULL,
  `marca_descp` varchar(255) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `marca`
--

INSERT INTO `marca` (`id_marca`, `marca_descp`) VALUES
(1, 'New Era'),
(2, 'Nike'),
(3, 'Adidas'),
(4, 'Puma'),
(5, 'Reebok'),
(6, 'Flexfit'),
(7, 'Under Armour'),
(8, 'Hurley'),
(9, 'DC Shoes'),
(10, 'Volcom'),
(11, 'Quiksilver'),
(12, 'Oakley'),
(13, 'Mitchell & Ness'),
(14, 'Champion');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

CREATE TABLE `mensajes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `respondido` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `mensajes`
--

INSERT INTO `mensajes` (`id`, `nombre`, `correo`, `mensaje`, `fecha`, `respondido`) VALUES
(1, 'Nidia', 'nidiavargas3636@gmail.com', 'Las gorras cuentan con una excelente calidad y sus colores son muy vibrantes', '2025-05-19 19:22:48', 1),
(2, 'Jose', 'jose12@gmail.com', 'Las gorras son muy resistentes, son hechas de un buen material sus costuras son muy buenas', '2025-05-19 19:23:44', 1),
(3, 'Dilan', 'dilanrodriguez232@gmail.com', 'las boinas son muy elegantes pero debería haber mas variedad en la tienda', '2025-05-19 19:24:49', 1),
(4, 'juan', 'juanpeerezj376@gmail.com', 'los gorros no sirven para el clima frio son muy delgadas', '2025-05-19 19:25:50', 1),
(6, 'Nidia', 'nidiavargas3636@gmail.com', 'Pedi una gorra hace 3 semanas y no he obtenido alguna repuesta de ella', '2025-07-12 23:04:35', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nomina`
--

CREATE TABLE `nomina` (
  `id_nomina` int(11) NOT NULL,
  `nombre_empleado` varchar(100) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `salario_mensual` decimal(12,2) NOT NULL,
  `dias_laborados` int(11) NOT NULL,
  `horas_extras_diurnas` int(11) DEFAULT 0,
  `horas_extras_nocturnas` int(11) DEFAULT 0,
  `horas_extras_diurnas_festivas` int(11) DEFAULT 0,
  `horas_extras_nocturnas_festivas` int(11) DEFAULT 0,
  `total_liquidacion` decimal(12,2) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `nomina`
--

INSERT INTO `nomina` (`id_nomina`, `nombre_empleado`, `cedula`, `salario_mensual`, `dias_laborados`, `horas_extras_diurnas`, `horas_extras_nocturnas`, `horas_extras_diurnas_festivas`, `horas_extras_nocturnas_festivas`, `total_liquidacion`, `fecha_registro`) VALUES
(1, 'Juan Perez', '1027526385', 2200000.00, 30, 1, 2, 1, 1, 2302008.33, '2025-10-15 20:20:35'),
(2, 'Nidia Vargas', '1027526385', 9560000.00, 30, 2, 1, 0, 3, 9225798.33, '2025-10-15 20:23:01'),
(3, 'Juan Moreno', '1016895418', 1450000.00, 25, 1, 1, 1, 2, 1333916.67, '2025-10-15 20:25:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parafiscales`
--

CREATE TABLE `parafiscales` (
  `id_parafiscal` int(11) NOT NULL,
  `nombre_responsable` varchar(100) NOT NULL,
  `cedula_responsable` varchar(20) NOT NULL,
  `total_nomina` decimal(12,2) NOT NULL,
  `sena` decimal(12,2) NOT NULL,
  `icbf` decimal(12,2) NOT NULL,
  `caja_compensacion` decimal(12,2) NOT NULL,
  `total_parafiscales` decimal(12,2) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `parafiscales`
--

INSERT INTO `parafiscales` (`id_parafiscal`, `nombre_responsable`, `cedula_responsable`, `total_nomina`, `sena`, `icbf`, `caja_compensacion`, `total_parafiscales`, `fecha_registro`) VALUES
(1, '', '', 13333.00, 266.66, 399.99, 533.32, 1199.97, '2025-10-15 20:34:42'),
(2, '', '', 13560000.00, 271200.00, 406800.00, 542400.00, 1220400.00, '2025-10-15 20:36:02'),
(3, '', '', 13560000.00, 271200.00, 406800.00, 542400.00, 1220400.00, '2025-10-15 20:37:39'),
(4, '', '', 13560000.00, 271200.00, 406800.00, 542400.00, 1220400.00, '2025-10-15 20:38:43'),
(5, 'Nidia Vargas', '1027526385', 1633250.00, 32665.00, 48997.50, 65330.00, 146992.50, '2025-10-15 20:41:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestaciones`
--

CREATE TABLE `prestaciones` (
  `id_prestacion` int(11) NOT NULL,
  `nombre_empleado` varchar(100) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `salario_mensual` decimal(12,2) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `fecha_retiro` date NOT NULL,
  `dias_trabajados` int(11) NOT NULL,
  `cesantias` decimal(12,2) NOT NULL,
  `interes_cesantias` decimal(12,2) NOT NULL,
  `prima_servicios` decimal(12,2) NOT NULL,
  `vacaciones` decimal(12,2) NOT NULL,
  `total_pagar` decimal(12,2) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `prestaciones`
--

INSERT INTO `prestaciones` (`id_prestacion`, `nombre_empleado`, `cedula`, `salario_mensual`, `fecha_ingreso`, `fecha_retiro`, `dias_trabajados`, `cesantias`, `interes_cesantias`, `prima_servicios`, `vacaciones`, `total_pagar`, `fecha_registro`) VALUES
(1, 'Nidia Vargas', '1027526385', 9562000.00, '2025-02-01', '2025-10-31', 272, 7224622.22, 866954.67, 7224622.22, 3612311.11, 18928510.22, '2025-10-15 20:46:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `promocion`
--

CREATE TABLE `promocion` (
  `id_promo` int(11) NOT NULL,
  `nombre_promo` varchar(255) NOT NULL,
  `promo_desc` text NOT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `estado` varchar(10) NOT NULL DEFAULT 'Activo',
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `promocion`
--

INSERT INTO `promocion` (`id_promo`, `nombre_promo`, `promo_desc`, `fecha_inicio`, `estado`, `id_usuario`) VALUES
(1, 'Promo 5%', '5%', '2025-05-16', 'Activo', 5),
(2, 'Promo 6%', '6%', '2025-05-16', 'Activo', 6),
(3, 'Promo 7%', '7%', '2025-05-16', 'Activo', 7),
(4, 'Promo 8%', '8%', '2025-05-16', 'Activo', 8),
(5, 'Promo 9%', '9%', '2025-05-16', 'Activo', 5),
(6, 'Promo 10%', '10%', '2025-05-16', 'Activo', 6),
(7, 'Promo Flash 5%', '5%', '2025-05-20', 'Activo', 7),
(8, 'Oferta Especial 6%', '6%', '2025-05-20', 'Activo', 8),
(9, 'Promo 7% Aniversario', '7%', '2025-05-20', 'Activo', 5),
(10, 'Descuento Express 8%', '8%', '2025-05-20', 'Activo', 6),
(11, 'Bienvenida 10%', '10%', '2025-07-13', 'Usado', 15),
(12, 'Bienvenida 10%', '10%', '2025-07-16', 'Usado', 16),
(13, 'Bienvenida 10%', '10%', '2025-07-23', 'Activo', 17),
(14, 'Bienvenida 10%', '10%', '2025-07-23', 'Activo', 18),
(15, 'Bienvenida 10%', '10%', '2025-08-19', 'Usado', 19),
(16, 'Cupón exclusivo del 10% para tu primera compra por registrarte.', '10%', '2025-09-13', 'Activo', 20),
(17, 'Cupón exclusivo del 10% para tu primera compra por registrarte.', '10%', '2025-09-13', 'Activo', 21),
(18, 'Cupón exclusivo del 10% para tu primera compra por registrarte.', '10%', '2025-09-13', 'Activo', 22),
(19, 'Cupón exclusivo del 10% para tu primera compra por registrarte.', '10%', '2025-09-13', 'Usado', 23);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resena`
--

CREATE TABLE `resena` (
  `id_resena` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `mensaje` varchar(255) NOT NULL,
  `estrellas` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `resena`
--

INSERT INTO `resena` (`id_resena`, `nombre`, `mensaje`, `estrellas`) VALUES
(1, 'Carlos Pérez', 'Muy buen servicio, quedé satisfecho.', 5),
(2, 'María Gómez', 'La calidad es aceptable pero podría mejorar.', 3),
(3, 'Juan Rodríguez', 'Excelente atención, lo recomiendo.', 5),
(4, 'Ana Torres', 'No cumplió del todo mis expectativas.', 2),
(5, 'Luis Fernández', 'Producto de muy buena calidad.', 4),
(6, 'Laura Morales', 'El envío fue rápido y seguro.', 5),
(7, 'Pedro Ramírez', 'El precio es justo para la calidad.', 4),
(8, 'Sofía Herrera', 'Me encantó el diseño, muy moderno.', 5),
(9, 'Diego Castro', 'Regular, esperaba más del producto.', 2),
(10, 'Valentina Ruiz', 'Todo salió perfecto, gracias.', 5),
(11, 'Andrés Mendoza', 'Llegó con retraso, pero está bien.', 3),
(12, 'Paola Vargas', 'Muy atentos en el servicio al cliente.', 5),
(13, 'Felipe Salazar', 'No recomiendo este producto.', 1),
(14, 'Camila Duarte', 'El producto cumple lo prometido.', 4),
(15, 'Julián Cárdenas', 'Estoy feliz con mi compra.', 5),
(16, 'Natalia Ríos', 'El color no era el que pedí.', 2),
(17, 'Sebastián López', 'Muy buena experiencia en general.', 5),
(18, 'Isabella Ramírez', 'El empaque estaba dañado.', 2),
(19, 'Mateo Jiménez', 'Rápido, sencillo y confiable.', 5),
(20, 'Daniela Ortiz', 'El material no parece duradero.', 2),
(21, 'Samuel Guerrero', 'La atención fue increíble.', 5),
(22, 'Gabriela Silva', 'Muy cómodo y útil, gracias.', 4),
(23, 'Manuel Pardo', 'El tamaño no coincidía.', 1),
(24, 'Andrea Sánchez', 'Muy buena calidad en los producto y muy buen servicio en la tienda', 5),
(25, 'Cristian Navarro', 'Aceptable por el precio.', 3),
(26, 'Diana Vargas', 'Hermoso, volvería a comprar.', 4),
(27, 'Diana Vargas', 'Hermoso, volvería a comprar.', 5),
(28, 'Juan Perez', 'Me encanto', 5),
(29, 'Nidia Vargas', 'Muy buena calidad', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `silueta`
--

CREATE TABLE `silueta` (
  `id_silueta` int(11) NOT NULL,
  `silueta_descp` varchar(255) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `silueta`
--

INSERT INTO `silueta` (`id_silueta`, `silueta_descp`) VALUES
(1, '59FIFTY'),
(2, 'LOW PROFILE 59FIFTY'),
(3, '9FIFTY'),
(4, '39THIRTY'),
(5, '9FORTY'),
(6, '9TWENTY'),
(7, '9FIFTY SS'),
(8, '9SEVENTY');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `talla`
--

CREATE TABLE `talla` (
  `id_talla` int(11) NOT NULL,
  `talla_descp` varchar(255) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `talla`
--

INSERT INTO `talla` (`id_talla`, `talla_descp`) VALUES
(1, 'Niños'),
(2, 'Adultos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_usuario`
--

CREATE TABLE `tipo_usuario` (
  `id_tipo_usu` int(11) NOT NULL,
  `tipo_descp` varchar(255) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tipo_usuario`
--

INSERT INTO `tipo_usuario` (`id_tipo_usu`, `tipo_descp`) VALUES
(1, 'Admin'),
(2, 'Cliente'),
(3, 'Bloqueado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(12) NOT NULL,
  `nombre` varchar(255) COLLATE utf8_spanish_ci NOT NULL,
  `apellido` varchar(255) COLLATE utf8_spanish_ci NOT NULL,
  `documento` int(12) NOT NULL,
  `contrasenia` varchar(255) COLLATE utf8_spanish_ci NOT NULL,
  `correo` varchar(255) COLLATE utf8_spanish_ci NOT NULL,
  `telefono` varchar(10) COLLATE utf8_spanish_ci NOT NULL,
  `id_tipo_usu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `apellido`, `documento`, `contrasenia`, `correo`, `telefono`, `id_tipo_usu`) VALUES
(1, 'Nidia', 'Vargas', 0, '290708', 'nidiavargas3636@gmail.com', '3108659745', 1),
(3, 'Jhoana', 'Espinel', 0, '123', 'jhonespinel123@gmaol.com', '3108495896', 1),
(5, 'nafer', 'diaz', 0, '091224AL', 'nafermartinez16@gmail.com', '3125644409', 1),
(6, 'Tania', 'Jimenez', 0, '1234', 'taniasofia2411@gmail.com', '3204536545', 1),
(7, 'Gorra', 'diamond cap', 0, '123', 'capdiamond6@gmail.com', '3108659745', 2),
(8, 'Gorra', 'diamond cap', 0, '123', 'capdiamond6@gmail.com', '3108659745', 3),
(9, 'Juan', 'Moreno', 0, 'elmascra', 'madiomxi@gmail.com', '3123504464', 1),
(10, 'Tania', 'Ramos', 0, '1234', 'tania@gmail.com', '3204536545', 1),
(11, 'Nafer', 'Suarez', 0, '091224', 'nafermartinez16@gmail.com', '3125644409', 1),
(12, 'Ramon', 'Ramos', 0, '12345', 'Ramonramos123@gmail.com', '3108976547', 2),
(13, 'Ramon', 'Ramos', 0, '123', 'nidiavargas3636@gmail.com', '3108976547', 2),
(14, 'Ramon', 'Ramos', 0, '123', 'nidiavargas3636@gmail.com', '3108976547', 2),
(15, 'Jhoana', 'Torres', 0, '123', 'nidiavargas3636@gmail.com', '3108976547', 2),
(16, 'sofia', 'gomez', 0, '241121', 'taniasofyjg@gmail.com', '3204536544', 2),
(17, 'paula', 'lopez', 0, 'paulalopex', 'prettywealthywoman27@gmail.com', '3118654479', 3),
(18, 'andea', 'lopez', 0, '1236', 'andreamonroy188@gmail.com', '3108659745', 3),
(19, 'Diana', 'Vargas', 0, '123', 'vpdiana06@gmail.com', '3059137446', 2),
(20, 'Nidia', 'Vargas', 0, '290708', 'yefer1972vargas@gmail.com', '3239639701', 2),
(21, 'Miranda', 'Melano', 0, '12345', 'mirandamelano6@gmail.com', '3108976547', 2),
(22, 'Ramon', 'Torres', 4081194, 'Hola123', 'Ramonramos12s3@gmail.com', '3108659745', 2),
(23, 'Mario', 'Melano', 20587640, 'Demo123', 'nidia@gmail.com', '3239639701', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `total` double DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_usuario`, `subtotal`, `correo`, `fecha`, `total`, `estado`) VALUES
(1, 1, 240000.00, 'nidiavargas3636@gmail.com', '2025-07-21 03:22:09', 240000, 'Completado'),
(2, 1, 120000.00, 'nidiavargas3636@gmail.com', '2025-07-21 03:50:38', 120000, 'Completado'),
(3, 1, 190000.00, 'nidiavargas3636@gmail.com', '2025-07-21 04:57:12', 190000, 'Completado'),
(4, 10, 2010000.00, 'taniasofia2411@gmail.com', '2025-07-23 21:34:20', 2010000, 'Completado'),
(5, 18, 5160000.00, 'andreamonroy188@gmail.com', '2025-07-23 23:35:27', 5160000, 'Completado'),
(6, 1, 288000.00, 'nidiavagas3636@gmail.com', '2025-07-30 22:55:26', 288000, 'Completado'),
(7, 16, 100000.00, 'nidiavargas3636@gmail.com', '2025-07-30 22:56:54', 100000, 'Completado'),
(8, 19, 624000.00, 'vpdiana06@gmail.com', '2025-08-19 01:33:54', 624000, 'Completado'),
(9, 1, 1232000.00, 'nidiavargas3636@gmail.com', '2025-08-26 02:59:29', 1232000, 'Completado'),
(10, 1, 7070000.00, 'nidiavargas3636@gmail.com', '2025-08-26 03:12:25', 6363000, 'Completado'),
(11, 16, 130000.00, 'nidiavargas3636@gmail.com', '2025-08-26 03:23:24', 117000, 'Completado'),
(12, 16, 294000.00, 'nidiavargas3636@gmail.com', '2025-08-26 03:26:23', 264600, 'Completado'),
(13, 16, 90000.00, 'nidiavargas3636@gmail.com', '2025-08-26 03:28:03', 81000, 'Completado'),
(14, 16, 41000.00, 'nidiavargas3636@gmail.com', '2025-08-26 03:47:33', 41000, 'Completado'),
(15, 16, 162000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:01:16', 145800, 'Completado'),
(16, 6, 90000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:13:07', 81000, 'Completado'),
(17, 16, 1120000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:20:38', 1008000, 'Completado'),
(18, 4, 45000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:25:41', 40500, 'Completado'),
(19, 16, 600000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:27:51', 540000, 'Completado'),
(20, 16, 80000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:29:32', 72000, 'Completado'),
(21, 16, 300000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:30:58', 270000, 'Completado'),
(22, 16, 30000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:32:44', 27000, 'Completado'),
(23, 16, 50000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:36:58', 500000, 'Completado'),
(24, 16, 90000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:37:22', 81000, 'Completado'),
(25, 16, 50000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:40:56', 45000, 'Completado'),
(26, 16, 90000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:41:56', 81000, 'Completado'),
(27, 15, 45000.00, 'nidiavargas3636@gmail.com', '2025-08-27 02:46:03', 40500, 'Completado'),
(28, 1, 34000.00, 'nidiavargas3636@gmail.com', '2025-08-30 18:58:37', 34000, 'Completado'),
(29, 1, 2180000.00, 'nidiavargas3636@gmail.com', '2025-08-30 19:29:13', 2180000, 'Completado'),
(30, 19, 102000.00, 'vpdiana06@gmail.com', '2025-08-30 20:34:11', 91800, 'Completado'),
(31, 19, 300000.00, 'nidiavargas3636@gmail.com', '2025-08-31 17:15:18', 300000, 'Completado'),
(32, 1, 600000.00, 'nidiavargas3636@gmail.com', '2025-09-01 02:20:56', 600000, 'Incumplido'),
(33, 23, 106000.00, 'nidia@gmail.com', '2025-09-13 00:00:00', 102173.4, 'Incumplido'),
(34, 1, 216000.00, 'nidiavargas3636@gmail.com', '2025-10-15 00:00:00', 228480, 'Pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `visitas`
--

CREATE TABLE `visitas` (
  `id` int(11) NOT NULL,
  `pagina` varchar(255) NOT NULL,
  `contador` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `visitas`
--

INSERT INTO `visitas` (`id`, `pagina`, `contador`) VALUES
(1, '', 44608);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `destacada`
--
ALTER TABLE `destacada`
  ADD PRIMARY KEY (`id_destacada`);

--
-- Indices de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_gorra` (`id_gorra`);

--
-- Indices de la tabla `gorra`
--
ALTER TABLE `gorra`
  ADD PRIMARY KEY (`id_gorra`),
  ADD KEY `id_talla` (`id_talla`),
  ADD KEY `id_silueta` (`id_silueta`),
  ADD KEY `id_marca` (`id_marca`),
  ADD KEY `id_destacada` (`id_destacada`);

--
-- Indices de la tabla `marca`
--
ALTER TABLE `marca`
  ADD PRIMARY KEY (`id_marca`);

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `nomina`
--
ALTER TABLE `nomina`
  ADD PRIMARY KEY (`id_nomina`);

--
-- Indices de la tabla `parafiscales`
--
ALTER TABLE `parafiscales`
  ADD PRIMARY KEY (`id_parafiscal`);

--
-- Indices de la tabla `prestaciones`
--
ALTER TABLE `prestaciones`
  ADD PRIMARY KEY (`id_prestacion`);

--
-- Indices de la tabla `promocion`
--
ALTER TABLE `promocion`
  ADD PRIMARY KEY (`id_promo`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `resena`
--
ALTER TABLE `resena`
  ADD PRIMARY KEY (`id_resena`);

--
-- Indices de la tabla `silueta`
--
ALTER TABLE `silueta`
  ADD PRIMARY KEY (`id_silueta`);

--
-- Indices de la tabla `talla`
--
ALTER TABLE `talla`
  ADD PRIMARY KEY (`id_talla`);

--
-- Indices de la tabla `tipo_usuario`
--
ALTER TABLE `tipo_usuario`
  ADD PRIMARY KEY (`id_tipo_usu`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `id_tipo_usu` (`id_tipo_usu`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`);

--
-- Indices de la tabla `visitas`
--
ALTER TABLE `visitas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `destacada`
--
ALTER TABLE `destacada`
  MODIFY `id_destacada` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT de la tabla `gorra`
--
ALTER TABLE `gorra`
  MODIFY `id_gorra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT de la tabla `marca`
--
ALTER TABLE `marca`
  MODIFY `id_marca` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `nomina`
--
ALTER TABLE `nomina`
  MODIFY `id_nomina` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `parafiscales`
--
ALTER TABLE `parafiscales`
  MODIFY `id_parafiscal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `prestaciones`
--
ALTER TABLE `prestaciones`
  MODIFY `id_prestacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `promocion`
--
ALTER TABLE `promocion`
  MODIFY `id_promo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `resena`
--
ALTER TABLE `resena`
  MODIFY `id_resena` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `silueta`
--
ALTER TABLE `silueta`
  MODIFY `id_silueta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `talla`
--
ALTER TABLE `talla`
  MODIFY `id_talla` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipo_usuario`
--
ALTER TABLE `tipo_usuario`
  MODIFY `id_tipo_usu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `visitas`
--
ALTER TABLE `visitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD CONSTRAINT `detalle_venta_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`),
  ADD CONSTRAINT `detalle_venta_ibfk_2` FOREIGN KEY (`id_gorra`) REFERENCES `gorra` (`id_gorra`);

--
-- Filtros para la tabla `gorra`
--
ALTER TABLE `gorra`
  ADD CONSTRAINT `gorra_ibfk_1` FOREIGN KEY (`id_talla`) REFERENCES `talla` (`id_talla`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `gorra_ibfk_2` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`id_marca`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `gorra_ibfk_3` FOREIGN KEY (`id_silueta`) REFERENCES `silueta` (`id_silueta`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `gorra_ibfk_4` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`id_marca`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `promocion`
--
ALTER TABLE `promocion`
  ADD CONSTRAINT `promocion_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_tipo_usu`) REFERENCES `tipo_usuario` (`id_tipo_usu`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
