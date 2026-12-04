-- El Cruce Digital: instalación de la base de datos con datos de demostración.
--
-- Importar una sola vez desde phpMyAdmin (pestaña Importar), sin seleccionar
-- ninguna base. Si ferreteria_el_cruce ya existe, la importación se detiene
-- en CREATE DATABASE y no modifica nada.
--
-- Las cuentas y las solicitudes son ficticias. Los productos no llevan fotografía
-- y sus códigos son de demostración.

SET NAMES utf8mb4;

CREATE DATABASE ferreteria_el_cruce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ferreteria_el_cruce;

-- Estructura

CREATE TABLE usuarios (
    id_usuario INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    clave_hash VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'empleado') NOT NULL,
    activo BOOLEAN NOT NULL,
    PRIMARY KEY (id_usuario),
    UNIQUE KEY uq_usuarios_correo (correo)
) ENGINE=InnoDB DEFAULT CHARACTER SET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categorias (
    id_categoria INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    visible BOOLEAN NOT NULL DEFAULT 1,
    PRIMARY KEY (id_categoria),
    UNIQUE KEY uq_categorias_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARACTER SET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE productos (
    id_producto INT NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(64) NOT NULL,
    id_categoria INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT NULL,
    imagen VARCHAR(255) NULL,
    visible BOOLEAN NOT NULL,
    PRIMARY KEY (id_producto),
    UNIQUE KEY uq_productos_codigo (codigo),
    KEY fk_productos_categorias (id_categoria),
    CONSTRAINT fk_productos_categorias
        FOREIGN KEY (id_categoria) REFERENCES categorias (id_categoria)
) ENGINE=InnoDB DEFAULT CHARACTER SET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE solicitudes (
    id_solicitud INT NOT NULL AUTO_INCREMENT,
    id_usuario_asignado INT NULL,
    cliente_nombre VARCHAR(120) NOT NULL,
    cliente_whatsapp VARCHAR(25) NOT NULL,
    cliente_correo VARCHAR(150) NOT NULL,
    observaciones TEXT NULL,
    estado ENUM('Pendiente', 'En proceso', 'Atendida', 'Cancelada') NOT NULL DEFAULT 'Pendiente',
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_solicitud),
    KEY fk_solicitudes_usuarios (id_usuario_asignado),
    CONSTRAINT fk_solicitudes_usuarios
        FOREIGN KEY (id_usuario_asignado) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB DEFAULT CHARACTER SET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE detalle_solicitud (
    id_detalle INT NOT NULL AUTO_INCREMENT,
    id_solicitud INT NOT NULL,
    id_producto INT NOT NULL,
    producto_nombre VARCHAR(150) NOT NULL,
    cantidad INT NOT NULL,
    PRIMARY KEY (id_detalle),
    KEY fk_detalle_solicitud_solicitudes (id_solicitud),
    KEY fk_detalle_solicitud_productos (id_producto),
    CONSTRAINT chk_detalle_solicitud_cantidad CHECK (cantidad > 0),
    CONSTRAINT fk_detalle_solicitud_solicitudes
        FOREIGN KEY (id_solicitud) REFERENCES solicitudes (id_solicitud),
    CONSTRAINT fk_detalle_solicitud_productos
        FOREIGN KEY (id_producto) REFERENCES productos (id_producto)
) ENGINE=InnoDB DEFAULT CHARACTER SET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cuentas de demostración

INSERT INTO usuarios (id_usuario, nombre, correo, clave_hash, rol, activo) VALUES
    (1, 'Administrador de demostración', 'administrador@demo.test', '$2y$10$N1fuqCd9pI1KUPn2Nzcmzu6XEDWZVVHfY5wYNqbVdKpU8PJEaHQOO', 'administrador', 1),
    (2, 'Empleado de demostración', 'empleado@demo.test', '$2y$10$iB.Uhpc8LsdjRZVrdowT3uaQMTsw0tjnnp8pFs5g9Q2j/DVA7sh9G', 'empleado', 1);

-- Categorías (visible = 0: no aparece en el catálogo)

INSERT INTO categorias (id_categoria, nombre, visible) VALUES
    (1, 'Herramientas eléctricas', 1),
    (2, 'Sin clasificar', 0),
    (3, 'Herramientas manuales', 1),
    (4, 'Pinturas y accesorios', 1),
    (5, 'Fontanería', 1),
    (6, 'Electricidad', 1),
    (7, 'Tornillería y fijación', 0),
    (8, 'Construcción', 1),
    (9, 'Agrícola y jardín', 1);

-- Productos

INSERT INTO productos (id_producto, codigo, id_categoria, nombre, descripcion, imagen, visible) VALUES
    (1, 'DEMO-0001', 1, 'Esmeril 4 1/2" P800403A Hoteche', NULL, NULL, 1),
    (2, 'DEMO-0002', 1, 'Esmeriladora angular 4 1/2" Jadever', NULL, NULL, 1),
    (3, 'DEMO-0003', 1, 'Esmeriladora inalámbrica 4 1/2" 20 V EMTOP', NULL, NULL, 1),
    (4, 'DEMO-0004', 1, 'Inversor para soldar 200 A bivoltaje 110/220 V EMTOP', NULL, NULL, 1),
    (5, 'DEMO-0005', 1, 'Rotomartillo SDS Plus 1/2" 800 W con accesorios EMTOP', NULL, NULL, 1),
    (6, 'DEMO-0006', 1, 'Router 1/2" y 1/4" 1600 W EMTOP', NULL, NULL, 1),
    (7, 'DEMO-0007', 1, 'Sierra caladora para madera EMTOP', NULL, NULL, 1),
    (8, 'DEMO-0008', 1, 'Sierra circular 7 1/4" 60 dientes EMTOP', NULL, NULL, 1),
    (9, 'DEMO-0009', 1, 'Taladro inalámbrico 3/8" 20 V con batería y cargador EMTOP', NULL, NULL, 1),
    (10, 'DEMO-0010', 1, 'Taladro inalámbrico 3/8" 20 V Jadever', NULL, NULL, 1),
    (11, 'DEMO-0011', 1, 'Taladro percutor 1/2" 1100 W velocidad variable EMTOP', NULL, NULL, 1),
    (12, 'DEMO-0012', 1, 'Taladro percutor inalámbrico 1/2" EMTOP', 'Taladro de uso domestico e industrial', NULL, 1),
    (13, 'DEMO-0013', 3, 'Alicate de corte diagonal 6" 1000 V Tramontina', 'El alicate de corte diagonal Tramontina de 6″ es una herramienta diseñada para realizar cortes precisos en cables, alambres y conductores eléctricos. Cuenta con mangos ergonómicos con aislamiento marcado de 1000 V, que proporcionan comodidad y firmeza durante su manipulación. Su diseño compacto facilita el trabajo en espacios reducidos.\r\n\r\nEspecificaciones técnicas:\r\n\r\n- Marca: Tramontina.\r\n- Longitud: 6 pulgadas (152,4 mm).\r\n- Material: Acero.\r\n- Tipo de corte: Diagonal.\r\n- Aislamiento indicado: 1000 V.\r\n- Mango: Ergonómico y antideslizante.\r\n- Color: Amarillo y negro.\r\n- Aplicaciones: Corte de cables, alambres y conductores eléctricos.\r\n\r\nIdeal para trabajos de electricidad, mantenimiento, instalaciones eléctricas y reparaciones profesionales o domésticas.', NULL, 1),
    (14, 'DEMO-0014', 3, 'Alicate de punta larga 8" Kennedy Tools', NULL, NULL, 1),
    (15, 'DEMO-0015', 3, 'Alicate de puntas 6" Brickell', NULL, NULL, 1),
    (16, 'DEMO-0016', 3, 'Cinta métrica 5 m Looking', NULL, NULL, 1),
    (17, 'DEMO-0017', 3, 'Juego de cubos con ratchet 1/2" de 12 piezas Tolsen', NULL, NULL, 1),
    (18, 'DEMO-0018', 3, 'Juego de destornilladores de 6 piezas', NULL, NULL, 1),
    (19, 'DEMO-0019', 3, 'Juego de herramientas de 186 piezas', NULL, NULL, 1),
    (20, 'DEMO-0020', 3, 'Llave combinada 12 mm Brickell', NULL, NULL, 1),
    (21, 'DEMO-0021', 3, 'Martillo con mango de madera Brickell', NULL, NULL, 1),
    (22, 'DEMO-0022', 3, 'Martillo de hierro 24 oz', NULL, NULL, 1),
    (23, 'DEMO-0023', 3, 'Nivel de aluminio 80 cm con 3 burbujas Hoteche', NULL, NULL, 1),
    (24, 'DEMO-0024', 3, 'Prensa de barra 80 x 300 mm Uyustools', NULL, NULL, 1),
    (25, 'DEMO-0025', 3, 'Serrucho 22" Truper', NULL, NULL, 1),
    (26, 'DEMO-0026', 4, 'Bandeja para pintura', NULL, NULL, 1),
    (27, 'DEMO-0027', 4, 'Barniz 3 en 1 color cedro, 1/4 de galón Xilo', NULL, NULL, 1),
    (28, 'DEMO-0028', 4, 'Brocha 2" cerda amarilla Brickell', NULL, NULL, 1),
    (29, 'DEMO-0029', 4, 'Brocha 3" cerda amarilla con mango de madera Brickell', NULL, NULL, 1),
    (30, 'DEMO-0030', 4, 'Kit para pintar: rodillo, felpa antigoteo y bandeja', NULL, NULL, 1),
    (31, 'DEMO-0031', 4, 'Pintura base aceite Corona, 1/4 de galón', NULL, NULL, 1),
    (32, 'DEMO-0032', 4, 'Pintura base agua Corona, galón', NULL, NULL, 1),
    (33, 'DEMO-0033', 4, 'Pintura en spray Fast Dry blanco Corona', NULL, NULL, 1),
    (34, 'DEMO-0034', 4, 'Pintura en spray Fast Dry negro 13,52 oz Corona', NULL, NULL, 1),
    (35, 'DEMO-0035', 4, 'Rodillo con felpa de poliéster 9" Pretul', NULL, NULL, 1),
    (36, 'DEMO-0036', 4, 'Rodillo profesional 9"', NULL, NULL, 1),
    (37, 'DEMO-0037', 4, 'Sellador Duretán blanco, cartucho', NULL, NULL, 1),
    (38, 'DEMO-0038', 4, 'Thinner fino, galón', NULL, NULL, 1),
    (39, 'DEMO-0039', 5, 'Adaptador hembra PVC 1/2"', 'La unión de PVC con rosca de 1/2″ es un accesorio diseñado para conectar tuberías y componentes roscados en instalaciones de fontanería. Su fabricación en PVC proporciona resistencia a la corrosión, la humedad y el desgaste. Su diseño compacto y ligero facilita la instalación y el mantenimiento de sistemas de conducción de agua.\r\n\r\nEspecificaciones técnicas:\r\n\r\n- Material: PVC (policloruro de vinilo).\r\n- Diámetro nominal: 1/2 pulgada.\r\n- Tipo de conexión: Rosca interna (hembra).\r\n- Color: Blanco.\r\n- Resistencia: Corrosión y humedad.\r\n- Aplicaciones: Instalaciones de fontanería, sistemas de riego y conexiones de tuberías.\r\n\r\nIdeal para trabajos de instalación, reparación y mantenimiento de sistemas hidráulicos domésticos y agrícolas.', NULL, 1),
    (40, 'DEMO-0040', 5, 'Cachera para fregadero cuello de ganso Boxer', NULL, NULL, 1),
    (41, 'DEMO-0041', 5, 'Cinta teflón pequeña Brickell', NULL, NULL, 1),
    (42, 'DEMO-0042', 5, 'Codo PVC con rosca 1/2"', NULL, NULL, 1),
    (43, 'DEMO-0043', 5, 'Ducha eléctrica 110/220 V Brickell', NULL, NULL, 1),
    (44, 'DEMO-0044', 5, 'Llave de paso 1/2" Brickell', NULL, NULL, 1),
    (45, 'DEMO-0045', 5, 'Pegamento para PVC Wet Dry 118 ml Lanco', NULL, NULL, 1),
    (46, 'DEMO-0046', 5, 'Sifón flexible para lavamanos con canasta push Brickell', NULL, NULL, 1),
    (47, 'DEMO-0047', 5, 'Sistema completo para tanque de inodoro', NULL, NULL, 1),
    (48, 'DEMO-0048', 5, 'Tee PVC 1/2"', NULL, NULL, 1),
    (49, 'DEMO-0049', 5, 'Tubo PVC sanitario 2"', NULL, NULL, 1),
    (50, 'DEMO-0050', 5, 'Tubo PVC sanitario 4"', NULL, NULL, 1),
    (51, 'DEMO-0051', 5, 'Tubo PVC SDR 40 de 3/4" x 6 m', NULL, NULL, 1),
    (52, 'DEMO-0052', 6, 'Apagador doble blanco Eagle', NULL, NULL, 1),
    (53, 'DEMO-0053', 6, 'Bombillo con sensor de movimiento 5 W E27', NULL, NULL, 1),
    (54, 'DEMO-0054', 6, 'Bombillo LED A60 12 W luz blanca Sylvania', NULL, NULL, 1),
    (55, 'DEMO-0055', 6, 'Breaker 1 x 15 A Eaton CH', NULL, NULL, 1),
    (56, 'DEMO-0056', 6, 'Breaker 1 x 20 A Cutler-Hammer', NULL, NULL, 1),
    (57, 'DEMO-0057', 6, 'Cable #12 blanco Argos', NULL, NULL, 1),
    (58, 'DEMO-0058', 6, 'Cable THHN #12 verde Argos', NULL, NULL, 1),
    (59, 'DEMO-0059', 6, 'Cable TSJ 2 x 14', NULL, NULL, 1),
    (60, 'DEMO-0060', 6, 'Caja metálica para 4 breakers', NULL, NULL, 1),
    (61, 'DEMO-0061', 6, 'Extensión polarizada 25 pies Uyustools', NULL, NULL, 1),
    (62, 'DEMO-0062', 6, 'Lámpara solar con sensor de movimiento', NULL, NULL, 1),
    (63, 'DEMO-0063', 6, 'Tomacorriente doble blanco Brickell', NULL, NULL, 1),
    (64, 'DEMO-0064', 6, 'Tomacorriente para exterior Jumbo Eagle', NULL, NULL, 1),
    (65, 'DEMO-0065', 8, 'Alambre negro', 'El alambre negro de construcción es un material de acero utilizado principalmente para el amarre y la sujeción de varillas en estructuras de concreto reforzado. Su flexibilidad y maleabilidad permiten realizar amarres firmes de manera rápida y sencilla, facilitando los trabajos de construcción y el armado de estructuras metálicas.\r\n\r\nEspecificaciones técnicas:\r\n\r\n- Material: Acero de bajo contenido de carbono.\r\n- Acabado: Negro, sin galvanizar.\r\n- Presentación: Rollo.\r\n- Características: Flexible, maleable y fácil de manipular.\r\n- Aplicaciones: Amarre de varillas, armado de columnas, vigas, zapatas y mallas de refuerzo.\r\n\r\nIdeal para proyectos de construcción residencial, comercial y obras de infraestructura, así como para trabajos generales de amarre y sujeción.', NULL, 1),
    (66, 'DEMO-0066', 8, 'Block 15 x 20 x 40 cm', NULL, NULL, 1),
    (67, 'DEMO-0067', 8, 'Block 20 x 20 x 40 cm', NULL, NULL, 1),
    (68, 'DEMO-0068', 8, 'Cal viva 14 kg', NULL, NULL, 1),
    (69, 'DEMO-0069', 8, 'Carretillo Espartaco verde', NULL, NULL, 1),
    (70, 'DEMO-0070', 8, 'Cemento de uso general 50 kg Holcim', NULL, NULL, 1),
    (71, 'DEMO-0071', 8, 'Lámina de zinc galvanizado ondulado #28 de 3,66 m', NULL, NULL, 1),
    (72, 'DEMO-0072', 8, 'Malla electrosoldada 2,20 x 6 m, cuadro 15 x 15 cm', NULL, NULL, 1),
    (73, 'DEMO-0073', 8, 'Mortero Fimarca Plus 25 kg', NULL, NULL, 1),
    (74, 'DEMO-0074', 8, 'Mortero fino 40 kg', NULL, NULL, 1),
    (75, 'DEMO-0075', 8, 'Mortero para concreto 40 kg', NULL, NULL, 1),
    (76, 'DEMO-0076', 8, 'Varilla deformada #3 (3/8")', NULL, NULL, 1),
    (77, 'DEMO-0077', 8, 'Varilla deformada 1/2"', NULL, NULL, 1),
    (78, 'DEMO-0078', 9, 'Alambre de púas Caimán 200 vrs', 'El alambre de púas Caimán es reconocido por su alta resistencia a la tracción y su recubrimiento galvanizado reforzado, que protege el acero contra la oxidación en climas húmedos. Este modelo cuenta con púas de cuatro puntas extremadamente afiladas y un trenzado de doble hilo que garantiza que el alambre no se estire ni pierda tensión con el paso del tiempo, siendo el estándar de seguridad para el sector agropecuario.\r\n\r\nEspecificaciones Técnicas:\r\nMarca: Caimán.\r\n-Longitud: 200 varas (aproximadamente 167 metros).\r\n-Material: Acero de alta resistencia con galvanizado pesado.\r\n-Diseño de púa: 4 puntas con separación uniforme.\r\n\r\nEstructura: Doble hilo trenzado para mayor soporte mecánico.', NULL, 1),
    (79, 'DEMO-0079', 9, 'Azadón jardinero', NULL, NULL, 1),
    (80, 'DEMO-0080', 9, 'Bomba de espalda para fumigar 20 L', NULL, NULL, 1),
    (81, 'DEMO-0081', 9, 'Machete 18" mango bicolor Bellota', NULL, NULL, 1),
    (82, 'DEMO-0082', 9, 'Machete 24" Masaca', NULL, NULL, 1),
    (83, 'DEMO-0083', 9, 'Manguera para jardín reforzada verde', NULL, NULL, 1),
    (84, 'DEMO-0084', 9, 'Motoguadaña a gasolina 45 cc EMTOP', NULL, NULL, 1),
    (85, 'DEMO-0085', 9, 'Motosierra a gasolina 18" 46 cc EMTOP', NULL, NULL, 1),
    (86, 'DEMO-0086', 9, 'Pala clásica con cabo metálico largo', NULL, NULL, 1),
    (87, 'DEMO-0087', 9, 'Pico zacho con hoja Masaca', NULL, NULL, 1),
    (88, 'DEMO-0088', 9, 'Pistola para manguera de 6 salidas Brickell', NULL, NULL, 1),
    (89, 'DEMO-0089', 9, 'Rastrillo de 24 dientes con cabo Masaca', NULL, NULL, 1),
    (90, 'DEMO-0090', 9, 'Sombrero para adulto A2E', NULL, NULL, 1),
    (91, 'DEMO-0091', 2, 'Producto de demostración sin publicar', 'Ejemplo de un producto oculto: solo se ve desde el panel.', NULL, 0);

-- Solicitudes ficticias

INSERT INTO solicitudes (id_solicitud, cliente_nombre, cliente_whatsapp, cliente_correo, observaciones, estado, fecha_creacion) VALUES
    (1, 'Persona Ficticia Uno', '+50600000001', 'cliente1@ejemplo.test', 'Solicitud ficticia de demostración.', 'Pendiente', '2026-12-01 09:15:00'),
    (2, 'Persona Ficticia Dos', '+50600000002', 'cliente2@ejemplo.test', 'Solicitud ficticia de demostración.', 'En proceso', '2026-11-30 14:40:00'),
    (3, 'Persona Ficticia Tres', '+50600000003', 'cliente3@ejemplo.test', NULL, 'Atendida', '2026-11-28 10:05:00');

INSERT INTO detalle_solicitud (id_detalle, id_solicitud, id_producto, producto_nombre, cantidad) VALUES
    (1, 1, 1, 'Esmeril 4 1/2" P800403A Hoteche', 2),
    (2, 1, 13, 'Alicate de corte diagonal 6" 1000 V Tramontina', 1),
    (3, 2, 26, 'Bandeja para pintura', 4),
    (4, 3, 39, 'Adaptador hembra PVC 1/2"', 1),
    (5, 3, 52, 'Apagador doble blanco Eagle', 3),
    (6, 3, 65, 'Alambre negro', 2);
