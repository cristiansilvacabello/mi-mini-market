-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3308
-- Tiempo de generación: 23-08-2025 a las 05:20:17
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
-- Base de datos: `db_minimarket`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caracteristicas`
--

CREATE TABLE `caracteristicas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `caracteristicas`
--

INSERT INTO `caracteristicas` (`id`, `nombre`, `descripcion`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Alimentos básicos', 'Incluyen productos esenciales para la dieta diaria, generalmente no perecibles y de uso frecuente en el hogar.', 1, '2025-08-15 23:39:58', '2025-08-15 23:39:58'),
(2, 'Lácteos y derivados', 'Alimentos de origen animal o vegetal que aportan calcio y proteínas.', 1, '2025-08-15 23:40:25', '2025-08-15 23:40:25'),
(3, 'Bebidas', 'Líquidos para consumo directo, fríos o calientes.', 1, '2025-08-15 23:40:39', '2025-08-15 23:40:39'),
(4, 'Carnes y embutidos', 'Proteínas animales frescas o procesadas.', 1, '2025-08-15 23:40:58', '2025-08-15 23:40:58'),
(5, 'Panadería y repostería', 'Productos horneados dulces o salados.', 1, '2025-08-15 23:41:17', '2025-08-15 23:41:17'),
(6, 'Snacks y confitería', 'Comidas rápidas y golosinas.', 1, '2025-08-15 23:41:32', '2025-08-15 23:41:32'),
(7, 'Productos de higiene', 'Artículos para cuidado personal', 1, '2025-08-15 23:41:53', '2025-08-15 23:41:53'),
(8, 'Limpieza', 'Artículos para limpieza del hogar.', 1, '2025-08-15 23:42:08', '2025-08-15 23:42:08'),
(9, 'Conservas y alimentos enlatados', 'Productos listos para consumir o cocinar.', 1, '2025-08-15 23:42:25', '2025-08-15 23:42:25'),
(10, 'Congelados', 'Alimentos preservados a baja temperatura.', 1, '2025-08-15 23:42:38', '2025-08-15 23:42:38'),
(11, 'Otros', 'Artículos adicionales que un minimarket puede ofrecer.', 1, '2025-08-15 23:42:50', '2025-08-15 23:42:50'),
(13, 'Tucapel', 'Marca chilena reconocida por su arroz de grano largo y calidad constante', 1, '2025-08-15 23:59:08', '2025-08-15 23:59:08'),
(14, 'Lider', 'Marca propia de supermercados, con harinas, azúcar y legumbres a precios accesibles', 1, '2025-08-15 23:59:24', '2025-08-15 23:59:24'),
(15, 'Lucchetti', 'Especialista en pastas y salsas, muy consumida en hogares chilenos.', 1, '2025-08-15 23:59:39', '2025-08-15 23:59:39'),
(16, 'Dos Caballos', 'Legumbres y cereales tradicionales en envases prácticos.', 1, '2025-08-15 23:59:54', '2025-08-15 23:59:54'),
(17, 'Colún', 'Cooperativa del sur de Chile, conocida por su leche, yogurt y quesos de alta calidad.', 1, '2025-08-16 00:00:11', '2025-08-16 00:00:11'),
(18, 'Soprole', 'Líder en lácteos y postres, con variedad de yogures, leches y cremas.', 1, '2025-08-16 00:00:25', '2025-08-16 00:00:25'),
(19, 'Nestlé', 'Marca internacional con leche condensada, yogures, helados y fórmulas infantiles.', 1, '2025-08-16 00:00:41', '2025-08-16 00:00:41'),
(20, 'Loncoleche', 'Lácteos de producción nacional, enfocados en leche fluida y saborizada.', 1, '2025-08-16 00:00:52', '2025-08-16 00:00:52'),
(21, 'Coca-Cola', 'Gaseosas y bebidas sin azúcar de consumo masivo.', 1, '2025-08-16 00:02:38', '2025-08-16 00:02:38'),
(22, 'Pepsi', 'Refrescos con variedad de sabores, incluyendo versiones sin azúcar.', 1, '2025-08-16 00:02:52', '2025-08-16 00:02:52'),
(23, 'Watts', 'Jugos y néctares de frutas producidos en Chile.', 1, '2025-08-16 00:03:21', '2025-08-16 00:03:21'),
(24, 'Cachantun', 'Agua mineral chilena con y sin gas.', 1, '2025-08-16 00:03:55', '2025-08-16 00:03:55'),
(25, 'Red Bull', 'Bebida energética reconocida mundialmente.', 1, '2025-08-16 00:04:07', '2025-08-16 00:04:07'),
(26, 'Cristal', 'Cerveza chilena de amplia distribución.', 1, '2025-08-16 00:04:19', '2025-08-16 00:04:19'),
(27, 'La Preferida', 'Embutidos como salchichas, jamón y longanizas.', 1, '2025-08-16 00:04:35', '2025-08-16 00:04:35'),
(28, 'San Jorge', 'Marca nacional de fiambres y productos cárnicos procesados.', 1, '2025-08-16 00:04:46', '2025-08-16 00:04:46'),
(29, 'PF Alimentos', 'Carnes procesadas y listas para cocinar o consumir.', 1, '2025-08-16 00:05:00', '2025-08-16 00:05:00'),
(30, 'Ideal', 'Pan de molde, bollería y tortillas para consumo rápido.', 1, '2025-08-16 00:05:14', '2025-08-16 00:05:14'),
(31, 'Marraqueta Panadería Local', 'Pan fresco tradicional chileno.', 1, '2025-08-16 00:05:27', '2025-08-16 00:05:27'),
(32, 'Costa', 'Galletas, chocolates y repostería variada.', 1, '2025-08-16 00:05:40', '2025-08-16 00:05:40'),
(33, 'Evercrisp', 'Papas fritas y snacks salados (Lays, Doritos, Cheetos).', 1, '2025-08-16 00:05:57', '2025-08-16 00:05:57'),
(34, 'M&M’s', 'Chocolates y confites en presentación individual y familiar.', 1, '2025-08-16 00:06:11', '2025-08-16 00:06:11'),
(35, 'Ambrosoli', 'Caramelos, chocolates y gomitas.', 1, '2025-08-16 00:06:56', '2025-08-16 00:06:56'),
(36, 'Colgate', 'Pasta dental y cepillos reconocidos internacionalmente.', 1, '2025-08-16 00:07:12', '2025-08-16 00:07:12'),
(37, 'Protex', 'Jabones antibacteriales.', 1, '2025-08-16 00:07:26', '2025-08-16 00:07:26'),
(38, 'Elite', 'Papel higiénico, servilletas y toallas de papel.', 1, '2025-08-16 00:07:38', '2025-08-16 00:07:38'),
(39, 'Lysol', 'Desinfectantes y limpiadores antibacteriales.', 1, '2025-08-16 00:07:54', '2025-08-16 00:07:54'),
(40, 'Quix', 'Detergente líquido para lavar loza.', 1, '2025-08-16 00:08:05', '2025-08-16 00:08:05'),
(41, 'Poett', 'Limpiadores aromatizantes multiuso.', 1, '2025-08-16 00:08:19', '2025-08-16 00:08:19'),
(42, 'San José', 'Atún y jurel enlatados.', 1, '2025-08-16 00:08:33', '2025-08-16 00:08:33'),
(43, 'Robinson Crusoe', 'Pescados y mariscos en conserva.', 1, '2025-08-16 00:08:44', '2025-08-16 00:08:44'),
(44, 'Vegetales y legumbres', 'Vegetales y legumbres enlatadas.', 1, '2025-08-16 00:09:20', '2025-08-16 00:09:20'),
(45, 'Frutos del Maipo', 'Verduras y frutas congeladas.', 1, '2025-08-16 00:09:31', '2025-08-16 00:09:31'),
(46, 'PF Listo', 'Comidas congeladas listas para calentar.', 1, '2025-08-16 00:09:49', '2025-08-16 00:09:49'),
(47, 'Savory', 'Helados de distintos formatos.', 1, '2025-08-16 00:10:00', '2025-08-16 00:10:00'),
(48, 'Dog Chow', 'Alimentos para perros.', 1, '2025-08-16 00:10:19', '2025-08-16 00:10:19'),
(49, 'Cat Chow', 'Alimentos para gatos.', 1, '2025-08-16 00:10:31', '2025-08-16 00:10:31'),
(50, 'Duracell', 'Pilas y baterías de larga duración.', 1, '2025-08-16 00:10:42', '2025-08-16 00:10:42'),
(51, 'Bolsa de 1kg', 'Para consumo familiar de arroz, pasta o harina.', 1, '2025-08-16 00:55:08', '2025-08-16 00:56:42'),
(52, 'Bolsa de 5 kg', 'Para consumo familiar de arroz, pasta o harina.', 1, '2025-08-16 00:55:19', '2025-08-16 00:57:07'),
(53, 'Bolsa de 10 kg', 'Para consumo familiar de arroz, pasta o harina.', 1, '2025-08-16 00:55:54', '2025-08-16 00:57:28'),
(54, 'Bolsa de 500g', 'Porción individual o pequeña familia.', 1, '2025-08-16 00:57:49', '2025-08-16 00:57:49'),
(55, 'Frasco/Envase', 'Para legumbres, cereales o aceites.', 1, '2025-08-16 00:58:02', '2025-08-16 00:58:02'),
(56, 'Sobre individual', 'Porciones individuales de azúcar, sal, sopas instantáneas.', 1, '2025-08-16 00:58:14', '2025-08-16 00:58:14'),
(57, 'Botella de 1L', 'Leche líquida, ideal para consumo diario.', 1, '2025-08-16 00:58:35', '2025-08-16 00:58:35'),
(58, 'Botella de 500ml', 'Leche líquida, ideal para consumo diario.', 1, '2025-08-16 00:58:50', '2025-08-16 00:58:50'),
(59, 'Vaso o envase individual', 'Yogures, postres lácteos.', 1, '2025-08-16 00:59:00', '2025-08-16 00:59:08'),
(60, 'Bloque o barra', 'Queso, mantequilla, ideal para cocinar o consumo familiar.', 1, '2025-08-16 00:59:22', '2025-08-16 00:59:22'),
(61, 'Unidad', 'Helados, cremas o mantequilla, en packs para almacenamiento.', 1, '2025-08-16 00:59:48', '2025-08-16 00:59:48'),
(62, 'Botella PET o vidrio', 'Agua, jugos, gaseosas, tamaños individuales o familiares.', 1, '2025-08-16 01:00:04', '2025-08-16 01:00:04'),
(63, 'Lata ml', 'Gaseosas, cervezas, porción individual.', 1, '2025-08-16 01:00:20', '2025-08-16 01:01:45'),
(64, 'Sobre', 'Café o té, formato para preparación individual.', 1, '2025-08-16 01:00:40', '2025-08-16 01:00:40'),
(65, 'Cápsula', 'Café o té, formato para preparación individual.', 1, '2025-08-16 01:00:50', '2025-08-16 01:00:50'),
(66, 'Porción individual', 'Carne fresca lista para una comida.', 1, '2025-08-16 01:01:08', '2025-08-16 01:01:08'),
(67, 'Bandeja carne', 'Carne de res, pollo o cerdo para varias porciones.', 1, '2025-08-16 01:01:19', '2025-08-16 01:03:24'),
(68, 'Paquete sellado', 'Salchichas, jamón, fiambres para conservar frescura.', 1, '2025-08-16 01:01:30', '2025-08-16 01:01:30'),
(69, 'Lata enbutido y/o conserva', 'Algunos embutidos en conserva para larga duración.', 1, '2025-08-16 01:02:18', '2025-08-16 01:02:18'),
(70, 'Unidad panaderia', 'Panes, pasteles o bollería individual.', 1, '2025-08-16 01:03:00', '2025-08-16 01:03:00'),
(71, 'Paquete', 'Galletas, panes o tortas en porciones para compartir.', 1, '2025-08-16 01:03:08', '2025-08-16 01:03:08'),
(72, 'Bandeja panaderia y/o reposteria', 'Pasteles o tartas grandes para celebraciones.', 1, '2025-08-16 01:03:46', '2025-08-16 01:03:46'),
(73, 'Bolsa individual', 'Papas fritas, frutos secos, chocolates pequeños.', 1, '2025-08-16 01:04:01', '2025-08-16 01:04:01'),
(74, 'Barra snacks y/o confiteria', 'Chocolate o caramelos de tamaño estándar.', 1, '2025-08-16 01:04:26', '2025-08-16 01:04:26'),
(75, 'Unidad higene', 'Jabón, champú, pasta dental, papel higiénico individual.', 1, '2025-08-16 01:04:44', '2025-08-16 01:04:44'),
(76, 'Dispensador', 'Jabón líquido, gel antibacterial, práctico para uso diario.', 1, '2025-08-16 01:04:56', '2025-08-16 01:04:56'),
(77, 'Botella limpieza', 'Detergentes, limpiadores líquidos, de uso doméstico.', 1, '2025-08-16 01:05:12', '2025-08-16 01:05:12'),
(78, 'Bolsa limpieza', 'Polvos de limpieza, escobas y trapos en presentación comercial.', 1, '2025-08-16 01:05:30', '2025-08-16 01:05:30'),
(79, 'Saco limpieza', 'Polvos de limpieza, escobas y trapos en presentación comercial.', 1, '2025-08-16 01:05:41', '2025-08-16 01:05:41'),
(80, 'Spray', 'Limpiadores multiusos, práctico para uso rápido.', 1, '2025-08-16 01:05:53', '2025-08-16 01:05:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `caracteristica_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `caracteristica_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-08-15 23:39:58', '2025-08-15 23:39:58'),
(2, 2, '2025-08-15 23:40:25', '2025-08-15 23:40:25'),
(3, 3, '2025-08-15 23:40:39', '2025-08-15 23:40:39'),
(4, 4, '2025-08-15 23:40:58', '2025-08-15 23:40:58'),
(5, 5, '2025-08-15 23:41:17', '2025-08-15 23:41:17'),
(6, 6, '2025-08-15 23:41:32', '2025-08-15 23:41:32'),
(7, 7, '2025-08-15 23:41:53', '2025-08-15 23:41:53'),
(8, 8, '2025-08-15 23:42:08', '2025-08-15 23:42:08'),
(9, 9, '2025-08-15 23:42:25', '2025-08-15 23:42:25'),
(10, 10, '2025-08-15 23:42:38', '2025-08-15 23:42:38'),
(11, 11, '2025-08-15 23:42:50', '2025-08-15 23:42:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria_producto`
--

CREATE TABLE `categoria_producto` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `categoria_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categoria_producto`
--

INSERT INTO `categoria_producto` (`id`, `producto_id`, `categoria_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-08-17 20:52:13', '2025-08-17 20:52:13'),
(2, 1, 11, '2025-08-17 20:52:13', '2025-08-17 20:52:13'),
(3, 2, 1, '2025-08-17 21:02:33', '2025-08-17 21:02:33'),
(4, 2, 11, '2025-08-17 21:02:33', '2025-08-17 21:02:33'),
(5, 3, 3, '2025-08-17 21:07:53', '2025-08-17 21:07:53'),
(6, 4, 1, '2025-08-17 21:10:08', '2025-08-17 21:10:08'),
(7, 4, 11, '2025-08-17 21:10:08', '2025-08-17 21:10:08'),
(8, 5, 3, '2025-08-18 02:12:45', '2025-08-18 02:12:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `persona_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `persona_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-08-16 01:26:40', '2025-08-16 01:26:40'),
(2, 2, '2025-08-16 01:26:54', '2025-08-16 01:26:54'),
(3, 3, '2025-08-16 01:27:14', '2025-08-16 01:27:14'),
(4, 4, '2025-08-16 01:27:29', '2025-08-16 01:27:29'),
(5, 5, '2025-08-16 01:27:48', '2025-08-16 01:27:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `comprobante_id` bigint(20) UNSIGNED DEFAULT NULL,
  `proveedore_id` bigint(20) UNSIGNED DEFAULT NULL,
  `fecha_hora` datetime NOT NULL,
  `impuesto` decimal(10,2) UNSIGNED NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `numero_comprobante` int(255) NOT NULL,
  `total` decimal(8,2) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `comprobante_id`, `proveedore_id`, `fecha_hora`, `impuesto`, `estado`, `numero_comprobante`, `total`, `created_at`, `updated_at`) VALUES
(3, 1, 2, '2025-08-17 17:31:44', 58.90, 1, 1, 368.90, '2025-08-17 21:33:04', '2025-08-17 21:33:04'),
(4, 1, 2, '2025-08-17 17:33:30', 2850.00, 1, 2, 17850.00, '2025-08-17 21:33:49', '2025-08-17 21:33:49'),
(5, 1, 2, '2025-08-17 22:13:06', 2850.00, 1, 3, 17850.00, '2025-08-18 02:13:34', '2025-08-18 02:13:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra_producto`
--

CREATE TABLE `compra_producto` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `compra_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio_compra` decimal(10,2) NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `compra_producto`
--

INSERT INTO `compra_producto` (`id`, `compra_id`, `producto_id`, `cantidad`, `precio_compra`, `precio_venta`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 1, 150.00, 200.00, '2025-08-17 21:33:04', '2025-08-17 21:33:04'),
(2, 3, 4, 1, 160.00, 210.00, '2025-08-17 21:33:04', '2025-08-17 21:33:04'),
(3, 4, 3, 10, 1500.00, 1650.00, '2025-08-17 21:33:49', '2025-08-17 21:33:49'),
(4, 5, 5, 10, 1500.00, 1650.00, '2025-08-18 02:13:34', '2025-08-18 02:13:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobantes`
--

CREATE TABLE `comprobantes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_comprobante` varchar(50) NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `comprobantes`
--

INSERT INTO `comprobantes` (`id`, `tipo_comprobante`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Factura', 1, '2025-08-17 21:13:29', '2025-08-17 21:13:29'),
(2, 'Boleta', 1, '2025-08-17 21:13:29', '2025-08-17 21:13:29'),
(3, 'Presupuesto', 1, '2025-08-17 21:14:04', '2025-08-17 21:14:04'),
(4, 'Orden de Compra (OC)', 1, '2025-08-17 21:14:04', '2025-08-17 21:14:04'),
(5, 'Guía de Despacho', 1, '2025-08-17 21:16:10', '2025-08-17 21:16:10'),
(6, 'Nota de Crédito', 1, '2025-08-17 21:16:10', '2025-08-17 21:16:10'),
(7, 'Nota de Débito', 1, '2025-08-17 21:16:51', '2025-08-17 21:16:51'),
(8, 'Recibo', 1, '2025-08-17 21:16:51', '2025-08-17 21:16:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos`
--

CREATE TABLE `documentos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_documento` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `documentos`
--

INSERT INTO `documentos` (`id`, `tipo_documento`, `created_at`, `updated_at`) VALUES
(1, 'RUT', '2025-08-16 01:23:50', '2025-08-16 01:23:55'),
(2, 'RUN', '2025-08-16 01:23:58', '2025-08-16 01:24:01'),
(3, 'Rut Provisorio', '2025-08-16 01:24:09', '2025-08-16 01:24:09'),
(4, 'Pasaporte', '2025-08-16 01:24:09', '2025-08-16 01:24:09'),
(5, 'DNI', '2025-08-16 01:26:04', '2025-08-16 01:26:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `caracteristica_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `caracteristica_id`, `created_at`, `updated_at`) VALUES
(1, 13, '2025-08-15 23:59:08', '2025-08-15 23:59:08'),
(2, 14, '2025-08-15 23:59:24', '2025-08-15 23:59:24'),
(3, 15, '2025-08-15 23:59:39', '2025-08-15 23:59:39'),
(4, 16, '2025-08-15 23:59:54', '2025-08-15 23:59:54'),
(5, 17, '2025-08-16 00:00:11', '2025-08-16 00:00:11'),
(6, 18, '2025-08-16 00:00:25', '2025-08-16 00:00:25'),
(7, 19, '2025-08-16 00:00:41', '2025-08-16 00:00:41'),
(8, 20, '2025-08-16 00:00:52', '2025-08-16 00:00:52'),
(9, 21, '2025-08-16 00:02:38', '2025-08-16 00:02:38'),
(10, 22, '2025-08-16 00:02:52', '2025-08-16 00:02:52'),
(11, 23, '2025-08-16 00:03:21', '2025-08-16 00:03:21'),
(12, 24, '2025-08-16 00:03:55', '2025-08-16 00:03:55'),
(13, 25, '2025-08-16 00:04:07', '2025-08-16 00:04:07'),
(14, 26, '2025-08-16 00:04:19', '2025-08-16 00:04:19'),
(15, 27, '2025-08-16 00:04:35', '2025-08-16 00:04:35'),
(16, 28, '2025-08-16 00:04:46', '2025-08-16 00:04:46'),
(17, 29, '2025-08-16 00:05:00', '2025-08-16 00:05:00'),
(18, 30, '2025-08-16 00:05:14', '2025-08-16 00:05:14'),
(19, 31, '2025-08-16 00:05:27', '2025-08-16 00:05:27'),
(20, 32, '2025-08-16 00:05:40', '2025-08-16 00:05:40'),
(21, 33, '2025-08-16 00:05:57', '2025-08-16 00:05:57'),
(22, 34, '2025-08-16 00:06:11', '2025-08-16 00:06:11'),
(23, 35, '2025-08-16 00:06:56', '2025-08-16 00:06:56'),
(24, 36, '2025-08-16 00:07:12', '2025-08-16 00:07:12'),
(25, 37, '2025-08-16 00:07:26', '2025-08-16 00:07:26'),
(26, 38, '2025-08-16 00:07:38', '2025-08-16 00:07:38'),
(27, 39, '2025-08-16 00:07:54', '2025-08-16 00:07:54'),
(28, 40, '2025-08-16 00:08:05', '2025-08-16 00:08:05'),
(29, 41, '2025-08-16 00:08:19', '2025-08-16 00:08:19'),
(30, 42, '2025-08-16 00:08:33', '2025-08-16 00:08:33'),
(31, 43, '2025-08-16 00:08:44', '2025-08-16 00:08:44'),
(32, 44, '2025-08-16 00:09:20', '2025-08-16 00:09:20'),
(33, 45, '2025-08-16 00:09:31', '2025-08-16 00:09:31'),
(34, 46, '2025-08-16 00:09:49', '2025-08-16 00:09:49'),
(35, 47, '2025-08-16 00:10:00', '2025-08-16 00:10:00'),
(36, 48, '2025-08-16 00:10:19', '2025-08-16 00:10:19'),
(37, 49, '2025-08-16 00:10:31', '2025-08-16 00:10:31'),
(38, 50, '2025-08-16 00:10:42', '2025-08-16 00:10:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_07_02_221802_create_documentos_table', 1),
(5, '2025_07_02_222247_create_personas_table', 1),
(6, '2025_07_02_222837_create_proveedores_table', 1),
(7, '2025_07_02_223835_create_clientes_table', 1),
(8, '2025_07_02_223944_create_comprobantes_table', 1),
(9, '2025_07_02_224054_create_compras_table', 1),
(10, '2025_07_02_233505_create_ventas_table', 1),
(11, '2025_07_03_011137_create_caracteristicas_table', 1),
(12, '2025_07_03_011417_create_categorias_table', 1),
(13, '2025_07_03_011611_create_marcas_table', 1),
(14, '2025_07_03_011638_create_presentacione_table', 1),
(15, '2025_07_03_011830_create_productos_table', 1),
(16, '2025_07_03_013448_create_categoria_producto_table', 1),
(17, '2025_07_03_013936_create_compra_producto_table', 1),
(18, '2025_07_03_015217_create_producto_venta_table', 1),
(19, '2025_08_15_214327_modify_personas_table_remove_unique_from_documento_id', 2),
(20, '2025_08_15_215630_remove_unique_documento_id_from_personas_table', 3),
(21, '2025_08_17_142058_corregir_indice_personas', 4),
(22, '2025_08_17_163410_corregir_indice_personas', 5),
(23, '2025_08_19_180326_create_permission_tables', 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(16, 'App\\Models\\User', 3),
(16, 'App\\Models\\User', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'ver-categoria', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(2, 'crear-categoria', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(3, 'editar-categoria', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(4, 'eliminar-categoria', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(5, 'ver-cliente', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(6, 'crear-cliente', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(7, 'editar-cliente', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(8, 'eliminar-cliente', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(9, 'ver-compra', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(10, 'crear-compra', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(11, 'mostrar-compra', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(12, 'eliminar-compra', 'web', '2025-08-19 23:10:40', '2025-08-19 23:10:40'),
(13, 'ver-marca', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(14, 'crear-marca', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(15, 'editar-marca', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(16, 'eliminar-marca', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(17, 'ver-presentacione', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(18, 'crear-presentacione', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(19, 'editar-presentacione', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(20, 'eliminar-presentacione', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(21, 'ver-producto', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(22, 'crear-producto', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(23, 'editar-producto', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(24, 'eliminar-producto', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(25, 'ver-proveedore', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(26, 'crear-proveedore', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(27, 'editar-proveedore', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(28, 'eliminar-proveedore', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(29, 'ver-venta', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(30, 'crear-venta', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(31, 'mostrar-venta', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(32, 'eliminar-venta', 'web', '2025-08-19 23:10:41', '2025-08-19 23:10:41'),
(33, 'ver-role', 'web', '2025-08-22 21:54:07', '2025-08-22 21:54:07'),
(34, 'crear-role', 'web', '2025-08-22 21:54:07', '2025-08-22 21:54:07'),
(35, 'editar-role', 'web', '2025-08-22 21:55:15', '2025-08-22 21:55:15'),
(36, 'eliminar-role', 'web', '2025-08-22 21:55:15', '2025-08-22 21:55:15'),
(37, 'ver-user', 'web', '2025-08-22 21:56:11', '2025-08-22 21:56:11'),
(38, 'crear-user', 'web', '2025-08-22 21:56:11', '2025-08-22 21:56:11'),
(39, 'editar-user', 'web', '2025-08-22 21:56:58', '2025-08-22 21:56:58'),
(40, 'eliminar-user', 'web', '2025-08-22 21:56:58', '2025-08-22 21:56:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas`
--

CREATE TABLE `personas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `razon_social` varchar(80) NOT NULL,
  `direccion` varchar(80) NOT NULL,
  `tipo_persona` varchar(200) NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `documento_id` bigint(20) UNSIGNED NOT NULL,
  `numero_documento` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `personas`
--

INSERT INTO `personas` (`id`, `razon_social`, `direccion`, `tipo_persona`, `estado`, `documento_id`, `numero_documento`, `created_at`, `updated_at`) VALUES
(1, 'Bastian Silva Vezzosi', 'el bajo s/n', 'natural', 1, 2, '15233968-k', '2025-08-16 01:26:40', '2025-08-16 01:26:40'),
(2, 'Soprocal', 'avda. valparaiso 785', 'juridica', 1, 1, '78554619-k', '2025-08-16 01:26:54', '2025-08-16 01:26:54'),
(3, 'wilmer mamani', 'loica bajo pc 8', 'natural', 1, 3, '44422231-0', '2025-08-16 01:27:14', '2025-08-16 01:27:14'),
(4, 'yaniberde', 'padre hurtado block 888 depto 125', 'natural', 1, 4, '1234567', '2025-08-16 01:27:29', '2025-08-16 01:27:29'),
(5, 'omar lopez', 'Los rulos pc 58', 'natural', 1, 5, '00254879', '2025-08-16 01:27:48', '2025-08-16 01:27:48'),
(33, 'alonso silva', 'lomas de manso 5', 'juridica', 1, 1, '61602123-0', '2025-08-17 20:39:16', '2025-08-17 20:39:16'),
(34, 'Verfrut', 'loica bajo pc 8', 'juridica', 1, 1, '77524689-k', '2025-08-17 20:40:14', '2025-08-17 20:40:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presentaciones`
--

CREATE TABLE `presentaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `caracteristica_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `presentaciones`
--

INSERT INTO `presentaciones` (`id`, `caracteristica_id`, `created_at`, `updated_at`) VALUES
(1, 51, '2025-08-16 00:55:08', '2025-08-16 00:55:08'),
(2, 52, '2025-08-16 00:55:19', '2025-08-16 00:55:19'),
(3, 53, '2025-08-16 00:55:54', '2025-08-16 00:55:54'),
(4, 54, '2025-08-16 00:57:49', '2025-08-16 00:57:49'),
(5, 55, '2025-08-16 00:58:02', '2025-08-16 00:58:02'),
(6, 56, '2025-08-16 00:58:14', '2025-08-16 00:58:14'),
(7, 57, '2025-08-16 00:58:35', '2025-08-16 00:58:35'),
(8, 58, '2025-08-16 00:58:50', '2025-08-16 00:58:50'),
(9, 59, '2025-08-16 00:59:00', '2025-08-16 00:59:00'),
(10, 60, '2025-08-16 00:59:22', '2025-08-16 00:59:22'),
(11, 61, '2025-08-16 00:59:48', '2025-08-16 00:59:48'),
(12, 62, '2025-08-16 01:00:04', '2025-08-16 01:00:04'),
(13, 63, '2025-08-16 01:00:20', '2025-08-16 01:00:20'),
(14, 64, '2025-08-16 01:00:40', '2025-08-16 01:00:40'),
(15, 65, '2025-08-16 01:00:50', '2025-08-16 01:00:50'),
(16, 66, '2025-08-16 01:01:08', '2025-08-16 01:01:08'),
(17, 67, '2025-08-16 01:01:19', '2025-08-16 01:01:19'),
(18, 68, '2025-08-16 01:01:30', '2025-08-16 01:01:30'),
(19, 69, '2025-08-16 01:02:18', '2025-08-16 01:02:18'),
(20, 70, '2025-08-16 01:03:00', '2025-08-16 01:03:00'),
(21, 71, '2025-08-16 01:03:08', '2025-08-16 01:03:08'),
(22, 72, '2025-08-16 01:03:46', '2025-08-16 01:03:46'),
(23, 73, '2025-08-16 01:04:01', '2025-08-16 01:04:01'),
(24, 74, '2025-08-16 01:04:26', '2025-08-16 01:04:26'),
(25, 75, '2025-08-16 01:04:44', '2025-08-16 01:04:44'),
(26, 76, '2025-08-16 01:04:56', '2025-08-16 01:04:56'),
(27, 77, '2025-08-16 01:05:12', '2025-08-16 01:05:12'),
(28, 78, '2025-08-16 01:05:30', '2025-08-16 01:05:30'),
(29, 79, '2025-08-16 01:05:41', '2025-08-16 01:05:41'),
(30, 80, '2025-08-16 01:05:53', '2025-08-16 01:05:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` int(50) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `descripcion` varchar(255) DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `img_path` varchar(255) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `marca_id` bigint(20) UNSIGNED NOT NULL,
  `presentacione_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `codigo`, `nombre`, `stock`, `descripcion`, `fecha_vencimiento`, `img_path`, `estado`, `marca_id`, `presentacione_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Manzana Verde', 0, 'verde', '2025-08-18', '1755463933Manzanasverdes.jpg', 0, 32, 1, '2025-08-17 20:52:13', '2025-08-17 21:09:14'),
(2, 2, 'Manzana-Roja', 0, 'roja', '2025-08-18', '1755464553_manzana-roja.jpg', 1, 32, 1, '2025-08-17 21:02:33', '2025-08-17 21:09:08'),
(3, 3, 'Coca Cola 1.5 lt', 9, 'coca botella 1.5 lt', '2025-08-25', '1755464873_cocacola1.5l.jpg', 1, 9, 7, '2025-08-17 21:07:53', '2025-08-17 21:07:53'),
(4, 4, 'Manzana-Verde', 1, 'manzana verde', '2025-08-18', '1755465008_Manzanasverdes.jpg', 1, 33, 1, '2025-08-17 21:10:08', '2025-08-17 21:10:08'),
(5, 5, 'Fanta 250', 10, NULL, '2025-08-17', '1755483165_FANTA-250CC-DESECHABLE.jpg', 1, 9, 9, '2025-08-18 02:12:45', '2025-08-18 02:12:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_venta`
--

CREATE TABLE `producto_venta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `producto_venta`
--

INSERT INTO `producto_venta` (`id`, `venta_id`, `producto_id`, `cantidad`, `precio_venta`, `descuento`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 200.00, 0.00, '2025-08-19 01:45:49', '2025-08-19 01:45:49'),
(2, 2, 3, 1, 1650.00, 50.00, '2025-08-19 01:46:38', '2025-08-19 01:46:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `persona_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `persona_id`, `created_at`, `updated_at`) VALUES
(1, 33, '2025-08-17 20:39:16', '2025-08-17 20:39:16'),
(2, 34, '2025-08-17 20:40:14', '2025-08-17 20:40:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'web', '2025-08-19 23:21:18', '2025-08-22 22:01:48'),
(16, 'Vendedor', 'web', '2025-08-21 00:43:26', '2025-08-21 01:45:51'),
(18, 'Invitado', 'web', '2025-08-21 01:55:52', '2025-08-21 01:55:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 18),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(5, 18),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(9, 18),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(13, 18),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(17, 18),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(21, 16),
(21, 18),
(22, 1),
(22, 16),
(23, 1),
(23, 16),
(24, 1),
(24, 16),
(25, 1),
(25, 18),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(29, 18),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('7eQ3LeTVbyOdnbOAnPDQep6SBl8QfI1gG9i7oxTE', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZVN4TnAzNkNwSzd5OVRFWjJiMHJZb3dIY2JvcDVNYTlQd2EyMndvciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jYXRlZ29yaWFzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1755919153);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Cristian Silva', 'admin@gmail.com', NULL, '$2y$12$N83Tr8zfApNpwkfLsTTRp.u4flMFUIIhmWapwkZFc2bCq/YMwmnk.', NULL, NULL, NULL),
(3, 'Daniela Silva', 'Dani@gmail.com', NULL, '$2y$12$FWMgMy1S41hTLh4utd5mZuuTLX56Czhqu/Xlq8tL3cAp3x/ydxg3y', NULL, '2025-08-22 03:45:37', '2025-08-22 03:45:37'),
(4, 'Fernanda Vezzosi', 'FerVezzosi@gmail.com', NULL, '$2y$12$0WSXnWKUu93nDaLBmhwr2u4ENpp9gKzyt1PeItvNHTdRHv9h0CUZq', NULL, '2025-08-22 03:48:49', '2025-08-22 03:48:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `fecha_hora` datetime NOT NULL,
  `impuesto` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `comprobante_id` bigint(20) UNSIGNED DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `numero_comprobante_venta` int(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `cliente_id`, `user_id`, `fecha_hora`, `impuesto`, `total`, `comprobante_id`, `estado`, `numero_comprobante_venta`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-08-18 21:45:13', 38.00, 238.00, 2, 1, 1, '2025-08-19 01:45:49', '2025-08-19 01:45:49'),
(2, 1, 1, '2025-08-18 21:46:17', 304.00, 1904.00, 2, 1, 2, '2025-08-19 01:46:38', '2025-08-19 01:46:38');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `caracteristicas`
--
ALTER TABLE `caracteristicas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categorias_caracteristica_id_unique` (`caracteristica_id`);

--
-- Indices de la tabla `categoria_producto`
--
ALTER TABLE `categoria_producto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_producto_producto_id_foreign` (`producto_id`),
  ADD KEY `categoria_producto_categoria_id_foreign` (`categoria_id`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clientes_persona_id_unique` (`persona_id`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compras_comprobante_id_foreign` (`comprobante_id`),
  ADD KEY `compras_proveedore_id_foreign` (`proveedore_id`);

--
-- Indices de la tabla `compra_producto`
--
ALTER TABLE `compra_producto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compra_producto_compra_id_foreign` (`compra_id`),
  ADD KEY `compra_producto_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `marcas_caracteristia_id_unique` (`caracteristica_id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indices de la tabla `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `personas`
--
ALTER TABLE `personas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_documento_numero` (`documento_id`,`numero_documento`);

--
-- Indices de la tabla `presentaciones`
--
ALTER TABLE `presentaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `presentaciones_caracteristia_id_unique` (`caracteristica_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `productos_marca_id_foreign` (`marca_id`),
  ADD KEY `productos_presentacione_id_foreign` (`presentacione_id`);

--
-- Indices de la tabla `producto_venta`
--
ALTER TABLE `producto_venta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_venta_venta_id_foreign` (`venta_id`),
  ADD KEY `producto_venta_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `proveedores_persona_id_unique` (`persona_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ventas_cliente_id_foreign` (`cliente_id`),
  ADD KEY `ventas_user_id_foreign` (`user_id`),
  ADD KEY `ventas_comprobante_id_foreign` (`comprobante_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `caracteristicas`
--
ALTER TABLE `caracteristicas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `categoria_producto`
--
ALTER TABLE `categoria_producto`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `compra_producto`
--
ALTER TABLE `compra_producto`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `documentos`
--
ALTER TABLE `documentos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT de la tabla `personas`
--
ALTER TABLE `personas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `presentaciones`
--
ALTER TABLE `presentaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `producto_venta`
--
ALTER TABLE `producto_venta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD CONSTRAINT `categorias_caracteristica_id_foreign` FOREIGN KEY (`caracteristica_id`) REFERENCES `caracteristicas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `categoria_producto`
--
ALTER TABLE `categoria_producto`
  ADD CONSTRAINT `categoria_producto_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `categoria_producto_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_persona_id_foreign` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_comprobante_id_foreign` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `compras_proveedore_id_foreign` FOREIGN KEY (`proveedore_id`) REFERENCES `proveedores` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `compra_producto`
--
ALTER TABLE `compra_producto`
  ADD CONSTRAINT `compra_producto_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `compra_producto_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD CONSTRAINT `marcas_caracteristia_id_foreign` FOREIGN KEY (`caracteristica_id`) REFERENCES `caracteristicas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `personas`
--
ALTER TABLE `personas`
  ADD CONSTRAINT `personas_documento_id_foreign` FOREIGN KEY (`documento_id`) REFERENCES `documentos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `presentaciones`
--
ALTER TABLE `presentaciones`
  ADD CONSTRAINT `presentaciones_caracteristia_id_foreign` FOREIGN KEY (`caracteristica_id`) REFERENCES `caracteristicas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_marca_id_foreign` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `productos_presentacione_id_foreign` FOREIGN KEY (`presentacione_id`) REFERENCES `presentaciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `producto_venta`
--
ALTER TABLE `producto_venta`
  ADD CONSTRAINT `producto_venta_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `producto_venta_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD CONSTRAINT `proveedores_persona_id_foreign` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_comprobante_id_foreign` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
