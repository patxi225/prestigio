
-- INSERTAR LAS 4 CATEGORIAS


INSERT INTO categorias (id, nombre, descripcion, activa) VALUES
(1, 'Entrantes', NULL, 1);
INSERT INTO categorias (id, nombre, descripcion, activa) VALUES
(2, 'Primeros', NULL, 1);
INSERT INTO categorias (id, nombre, descripcion, activa) VALUES
(3, 'Segundos', NULL, 1);
INSERT INTO categorias (id, nombre, descripcion, activa) VALUES
(4, 'Postres', NULL, 1);



-- INSERTAR TODOS LOS PRODUCTOS
INSERT INTO productos
(id, categoria_id, nombre, descripcion, precio, imagen, activo)
VALUES
(1, 1, 'Burrata di Puglia', 'Tomates confitados · Albahaca fresca', 16.00, 'burrata.webp', 1),
(2, 1, 'Carpaccio di Manzo', 'Parmesano · Rúcula · Limón', 19.00, 'carpaccio.webp', 1),
(3, 1, 'Arancini al Tartufo', 'Risotto cremoso · Mozzarella', 14.00, 'arancini.webp', 1),
(4, 1, 'Capesante al Burro', 'Vieiras · Mantequilla · Limón', 22.00, 'capesante.webp', 1),
(5, 1, 'Prosciutto di Parma', 'Jamón curado · Parmigiano Reggiano', 21.00, 'prosciutto.webp', 1),
(6, 1, 'Vitello Tonnato', 'Ternera asada · Salsa de atún', 18.00, 'vitello.webp', 1),

(7, 2, 'Tagliatelle al Tartufo', 'Pasta fresca · Trufa negra · Parmesano', 24.00, 'tagliatelle.webp', 1),
(8, 2, 'Ragù alla Bolognese', 'Tagliatelle · Ragú de ternera · Tomate', 18.00, 'ragu.webp', 1),
(9, 2, 'Risotto ai Funghi Porcini', 'Arroz cremoso · Setas porcini · Parmesano', 20.00, 'risotto.webp', 1),
(10, 2, 'Ravioli di Ricotta e Spinaci', 'Ricotta · Espinacas · Mantequilla y salvia', 17.00, 'ravioli.webp', 1),
(11, 2, 'Spaghetti alla Carbonara', 'Guanciale · Pecorino romano · Huevo', 16.00, 'spaghetti.webp', 1),
(12, 2, 'Gnocchi al Gorgonzola', 'Ñoquis caseros · Gorgonzola · Nueces', 15.00, 'gnocchi.webp', 1),

(13, 3, 'Filetto Performante', 'Solomillo de ternera · Salsa de vino tinto', 28.00, 'filetto.webp', 1),
(14, 3, 'Ossobuco alla Milanese', 'Jarrete de ternera · Risotto a la milanesa', 26.00, 'ossobuco.webp', 1),
(15, 3, 'Salmone alla Griglia', 'Salmón · Verduras de temporada', 22.00, 'salmone.webp', 1),
(16, 3, 'Pollo al Limone', 'Pollo · Salsa de limón · Romero', 20.00, 'pollo.webp', 1),
(17, 3, 'Branzino alla Ligure', 'Lubina · Patatas · Aceitunas · Tomate', 21.00, 'branzino.webp', 1),
(18, 3, 'Bistecca alla Fiorentina', 'Ternera a la parrilla · Corte para compartir', 60.00, 'bistecca.webp', 1),

(19, 4, 'Tiramisù', 'Mascarpone · Café · Cacao', 8.00, 'tiramisu.webp', 1),
(20, 4, 'Panna Cotta', 'Nata · Vainilla', 7.00, 'panna.webp', 1),
(21, 4, 'Semifreddo al Limone', 'Limón · Nata', 8.00, 'semifreddo.webp', 1),
(22, 4, 'Torta di Cioccolato', 'Chocolate · Cacao', 8.00, 'torta.webp', 1),
(23, 4, 'Gelato Artigianale', 'Helado artesanal italiano', 6.00, 'gelato.webp', 1),
(24, 4, 'Cannoli Siciliani', 'Masa crujiente · Crema dulce', 9.00, 'cannoli.webp', 1);


-- AÑADIR LOS INGREDIENTES



INSERT INTO ingredientes (id, nombre, precio_extra, activo) VALUES
(1, 'Tomates cherry confitados', 1.00, 1),
(2, 'Rúcula fresca', 0.50, 1),
(3, 'Pistacho tostado', 1.50, 1),
(4, 'Jamón de Parma', 2.50, 1),
(5, 'Trufa negra rallada', 3.00, 1),
(6, 'Parmesano Reggiano', 1.50, 1),
(7, 'Aceite de oliva aromatizado', 0.75, 1),
(8, 'Lascas de Parmesano', 1.50, 1),
(9, 'Alcaparras', 0.75, 1),
(10, 'Mayonesa de trufa', 1.50, 1),
(11, 'Fonduta de Parmesano', 1.50, 1),
(12, 'Perejil fresco', 0.50, 1),
(13, 'Mantequilla de limón', 1.00, 1),
(14, 'Panceta crujiente', 1.50, 1),
(15, 'Perejil picado', 0.50, 1),
(16, 'Crema de burrata', 2.00, 1),
(17, 'Higos frescos', 1.50, 1),
(18, 'Ralladura de limón', 0.50, 1),
(19, 'Salsa tonnata extra', 1.50, 1),
(20, 'Setas porcini', 2.00, 1),
(21, 'Ragù extra', 2.00, 1),
(22, 'Albahaca fresca', 0.50, 1),
(23, 'Porcini extra', 2.00, 1),
(24, 'Aceite de trufa', 1.50, 1),
(25, 'Mantequilla de salvia', 1.00, 1),
(26, 'Nueces tostadas', 1.00, 1),
(27, 'Guanciale extra', 2.00, 1),
(28, 'Pecorino Romano', 1.50, 1),
(29, 'Yema de huevo', 1.00, 1),
(30, 'Salsa Gorgonzola extra', 1.50, 1),
(31, 'Nueces caramelizadas', 1.00, 1),
(32, 'Mantequilla de trufa', 2.00, 1),
(33, 'Setas salteadas', 2.00, 1),
(34, 'Foie gras', 3.00, 1),
(35, 'Gremolata', 1.00, 1),
(36, 'Risotto alla Milanese', 3.00, 1),
(37, 'Eneldo fresco', 0.50, 1),
(38, 'Espárragos verdes', 2.00, 1),
(39, 'Salsa de limón', 1.00, 1),
(40, 'Aceitunas negras', 1.00, 1),
(41, 'Romero fresco', 0.50, 1),
(42, 'Salsa de limón extra', 1.00, 1),
(43, 'Tomates cherry', 1.00, 1),
(44, 'Aceitunas Taggiasche', 1.50, 1),
(45, 'Alcaparras extra', 0.75, 1),
(46, 'Mantequilla de hierbas', 1.50, 1),
(47, 'Champiñones a la parrilla', 2.00, 1),
(48, 'Sal Maldon', 0.75, 1),
(49, 'Cacao extra', 0.50, 1),
(50, 'Crema de mascarpone extra', 1.50, 1),
(51, 'Virutas de chocolate', 1.00, 1),
(52, 'Frutos rojos', 1.50, 1),
(53, 'Salsa de caramelo', 1.00, 1),
(54, 'Pistacho picado', 1.50, 1),
(55, 'Merengue italiano', 1.00, 1),
(56, 'Salsa de frutos rojos', 1.50, 1),
(57, 'Almendra caramelizada', 1.00, 1),
(58, 'Ganache de chocolate', 1.50, 1),
(59, 'Helado de vainilla', 1.50, 1),
(60, 'Avellanas tostadas', 1.00, 1),
(61, 'Salsa de chocolate', 1.00, 1),
(62, 'Galleta crujiente', 0.75, 1),
(63, 'Frutos secos', 1.00, 1),
(64, 'Pistacho triturado', 1.00, 1),
(65, 'Naranja confitada', 1.00, 1),
(66, 'Chocolate negro', 1.00, 1);


-- AÑADIR LOS INGEDIETES A LOS PLATOS


INSERT INTO producto_ingrediente (producto_id, ingrediente_id, cantidad) VALUES
(1, 1, 1.00),
(1, 2, 1.00),
(1, 3, 1.00),
(1, 4, 1.00),
(1, 5, 1.00),
(1, 6, 1.00),
(1, 7, 1.00),

(2, 2, 1.00),
(2, 8, 1.00),
(2, 9, 1.00),

(3, 10, 1.00),
(3, 11, 1.00),
(3, 12, 1.00),

(4, 13, 1.00),
(4, 14, 1.00),
(4, 15, 1.00),

(5, 2, 1.00),
(5, 16, 1.00),
(5, 17, 1.00),

(6, 9, 1.00),
(6, 18, 1.00),
(6, 19, 1.00),

(7, 5, 1.00),
(7, 8, 1.00),
(7, 20, 1.00),

(8, 8, 1.00),
(8, 21, 1.00),
(8, 22, 1.00),

(9, 8, 1.00),
(9, 23, 1.00),
(9, 24, 1.00),

(10, 8, 1.00),
(10, 25, 1.00),
(10, 26, 1.00),

(11, 27, 1.00),
(11, 28, 1.00),
(11, 29, 1.00),

(12, 8, 1.00),
(12, 30, 1.00),
(12, 31, 1.00),

(13, 32, 1.00),
(13, 33, 1.00),
(13, 34, 1.00),

(14, 8, 1.00),
(14, 35, 1.00),
(14, 36, 1.00),

(15, 37, 1.00),
(15, 38, 1.00),
(15, 39, 1.00),

(16, 40, 1.00),
(16, 41, 1.00),
(16, 42, 1.00),

(17, 43, 1.00),
(17, 44, 1.00),
(17, 45, 1.00),

(18, 46, 1.00),
(18, 47, 1.00),
(18, 48, 1.00),

(19, 49, 1.00),
(19, 50, 1.00),
(19, 51, 1.00),

(20, 52, 1.00),
(20, 53, 1.00),
(20, 54, 1.00),

(21, 55, 1.00),
(21, 56, 1.00),
(21, 57, 1.00),

(22, 58, 1.00),
(22, 59, 1.00),
(22, 60, 1.00),

(23, 61, 1.00),
(23, 62, 1.00),
(23, 63, 1.00),

(24, 64, 1.00),
(24, 65, 1.00),
(24, 66, 1.00);


-- INSERT DE OFERTAS


INSERT INTO ofertas
(id, nombre, descripcion, tipo, valor, codigo, fecha_inicio, fecha_fin, activa, compra_minima)
VALUES
(1, 'descuento si gastas mas de 100', '5% de descuento en pedidos superiores a 100€', 'descuento', 5.00, NULL, '2026-11-27 15:17:30', NULL, 1, 100.00),

(2, '3x2 en postres', 'compra 3 postres y paga solamente 2', 'combo', 3.00, NULL, '2026-11-27 15:44:00', NULL, 1, NULL);


DESCRIBE usuarios;

UPDATE usuarios
SET rol = 'admin'
WHERE email = 'patxipalaciosmayenco@gmail.com';

SELECT id, nombre, email, rol
FROM usuarios;

UPDATE usuarios
SET rol = 'usuario'
WHERE email = 'patxipalaciosmayenco@gmail.com';

UPDATE usuarios
SET rol = 'admin'
WHERE email = 'patxipalaciosmayenco4@gmail.com';


SELECT id, email, rol
FROM usuarios
WHERE id = 10;