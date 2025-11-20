-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 20-11-2025 a las 05:54:16
-- Versión del servidor: 8.0.43-0ubuntu0.24.04.2
-- Versión de PHP: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `prendas_suntuosas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ci` varchar(20) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `creado_en` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `ci`, `telefono`, `direccion`, `creado_en`) VALUES
(1, 'Juan Pérez', '1234567 LP', '77777777', 'Av. 6 de Agosto #123, Sopocachi', '2025-11-19 21:14:36'),
(2, 'María González', '7654321 LP', '70000000', 'Calle Comercio #456, Casco Viejo', '2025-11-19 21:14:36'),
(3, 'Diego Villarroel', '4895623 LP', '71566332', 'Av. Busch #1542, Miraflores', '2025-11-19 21:14:36'),
(4, 'Ximena Quispe', '8451236 LP', '60544789', 'Calle 17 de Obrajes #200', '2025-11-19 21:14:36'),
(5, 'Carlos Condori', '5963214 OR', '77215487', 'Av. Cívica, El Alto', '2025-11-19 21:14:36'),
(6, 'Lorena Vaca', '3652147 SC', '70988521', 'Condominio Los Pinos, Bloque 4', '2025-11-19 21:14:36'),
(7, 'Gustavo Mendoza', '6842357 CB', '69852147', 'Achumani, Calle 12', '2025-11-19 21:14:36'),
(9, 'aaaaaa', 'aaaaaa', '', '', '2025-11-20 01:43:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` int NOT NULL,
  `proveedor_id` int NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `proveedor_id`, `fecha`, `total`) VALUES
(1, 5, '2025-10-10 10:00:00', 11250.00),
(2, 2, '2025-10-15 15:00:00', 7500.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_compras`
--

CREATE TABLE `detalle_compras` (
  `id` int NOT NULL,
  `compra_id` int NOT NULL,
  `prenda_id` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_compra` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `detalle_compras`
--

INSERT INTO `detalle_compras` (`id`, `compra_id`, `prenda_id`, `cantidad`, `precio_compra`, `subtotal`) VALUES
(1, 1, 4, 2, 1500.00, 3000.00),
(2, 1, 8, 1, 4000.00, 4000.00),
(3, 1, 6, 5, 450.00, 2250.00),
(4, 2, 7, 5, 1500.00, 7500.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id` int NOT NULL,
  `venta_id` int NOT NULL,
  `prenda_id` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id`, `venta_id`, `prenda_id`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 7, 1, 3200.00, 3200.00),
(2, 1, 6, 1, 850.00, 850.00),
(3, 2, 1, 2, 150.00, 300.00),
(4, 3, 8, 1, 5500.00, 5500.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prendas`
--

CREATE TABLE `prendas` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `talla` varchar(10) DEFAULT NULL,
  `color` varchar(30) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `foto` varchar(255) DEFAULT NULL,
  `creado_en` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `prendas`
--

INSERT INTO `prendas` (`id`, `nombre`, `tipo`, `talla`, `color`, `precio`, `stock`, `foto`, `creado_en`) VALUES
(1, 'Blusa de Seda', 'Blusa', 'M', 'Blanco', 150.00, 8, 'img_691e6ed8365fb.jpeg', '2025-11-19 21:14:36'),
(2, 'Pantalón Formal', 'Pantalón', 'L', 'Azul Marino', 200.00, 5, 'img_691e6e8ee913b.jpg', '2025-11-19 21:14:36'),
(3, 'Vestido Elegante', 'Vestido', 'S', 'Rojo', 350.00, 3, 'img_691e6e3cdd9ad.jpeg', '2025-11-19 21:14:36'),
(4, 'Poncho de Vicuña Legitima', 'Abrigo', 'UNICA', 'Vicuña', 3500.00, 2, 'img_691e6de08d866.png', '2025-11-19 21:14:36'),
(5, 'Chaqueta de Cuero Reptil', 'Chaqueta', 'M', 'Verde', 2100.00, 0, 'img_691e6d8ecabb0.jpg', '2025-11-19 21:14:36'),
(6, 'Sombrero Borsalino Fino', 'Sombrero', '58', 'Negro', 850.00, 4, 'img_691e6d41645e1.jpg', '2025-11-19 21:14:36'),
(7, 'Traje Ejecutivo Italiano', 'Traje', '42', 'Negro', 3200.00, 4, 'img_691e6d005131d.jpg', '2025-11-19 21:14:36'),
(8, 'Manta de Vicuña Pura', 'Accesorio', 'UNICA', 'Natural', 5500.00, 0, 'img_691e6cc7b4b0c.jpg', '2025-11-19 21:14:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `creado_en` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `nombre`, `telefono`, `direccion`, `creado_en`) VALUES
(1, 'Textiles Andinos', '2222222', 'Zona El Alto, Av. Juan Pablo II', '2025-11-19 21:14:36'),
(2, 'Importadora Fashion', '2333333', 'Av. Mariscal Santa Cruz, Edif. Esperanza', '2025-11-19 21:14:36'),
(3, 'Curtiembre La Paz Premium', '2812345', 'Carretera a Viacha Km 5', '2025-11-19 21:14:36'),
(4, 'Joyería Bolivianita Real', '2315678', 'Calle Comercio, Galería Luz', '2025-11-19 21:14:36'),
(5, 'Textiles de Vicuña Andina', '71548899', 'Zona Villa Adela, El Alto', '2025-11-19 21:14:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('administrador','vendedor') NOT NULL DEFAULT 'vendedor',
  `creado_en` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `contrasena`, `rol`, `creado_en`) VALUES
(1, 'Erick Fernando Poma Condori', 'admin', '0000', 'administrador', '2025-11-19 21:14:36'),
(2, 'Camila Torrez', 'vendedor1', '0000', 'vendedor', '2025-11-19 21:14:36'),
(3, 'Miguel Angel Mamani', 'vendedor2', '0000', 'vendedor', '2025-11-19 21:14:36'),
(4, 'Fernando Condori', 'fernando', '$2y$10$IGPqM0EitNJF9GZW2e6yguz9wtFYfWCNRalgLA/hnM64tRfef9HvC', 'vendedor', '2025-11-19 21:17:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int NOT NULL,
  `cliente_id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL,
  `metodo_pago` varchar(30) DEFAULT NULL,
  `estado` enum('pagada','pendiente','anulada') NOT NULL DEFAULT 'pagada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `cliente_id`, `usuario_id`, `fecha`, `total`, `metodo_pago`, `estado`) VALUES
(1, 1, 1, '2025-11-12 09:30:00', 4050.00, 'Tarjeta', 'pagada'),
(2, 2, 2, '2025-11-13 11:00:00', 300.00, 'Efectivo', 'pagada'),
(3, 6, 1, '2025-11-14 16:45:00', 5500.00, 'Transferencia', 'pagada');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ci` (`ci`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proveedor_id` (`proveedor_id`);

--
-- Indices de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compra_id` (`compra_id`),
  ADD KEY `prenda_id` (`prenda_id`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venta_id` (`venta_id`),
  ADD KEY `prenda_id` (`prenda_id`);

--
-- Indices de la tabla `prendas`
--
ALTER TABLE `prendas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `prendas`
--
ALTER TABLE `prendas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD CONSTRAINT `detalle_compras_ibfk_1` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_compras_ibfk_2` FOREIGN KEY (`prenda_id`) REFERENCES `prendas` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ventas_ibfk_2` FOREIGN KEY (`prenda_id`) REFERENCES `prendas` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
