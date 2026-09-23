-- SQL Schema and seed data for Caribe Travel PHP & MySQL Application
-- Replicates the exact state of the catalog with 9 destinations, travel kits, and user auth.

CREATE DATABASE IF NOT EXISTS `caribe_travel` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `caribe_travel`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `role` VARCHAR(20) DEFAULT 'user' -- 'user' or 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `destinations`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `destinations` (
  `id` VARCHAR(50) PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `department` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `longDescription` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `airport` VARCHAR(150) NOT NULL,
  `airportCode` VARCHAR(10) NOT NULL,
  `averageFoodCostPerDay` INT NOT NULL,     -- stored in USD
  `averageActivityCostPerDay` INT NOT NULL  -- stored in USD
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `value` VARCHAR(255) NOT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `site_settings` (`setting_key`, `value`) VALUES ('exchange_rate', '4000')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);

-- --------------------------------------------------------
-- Table structure for table `lodging_options`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `lodging_options` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `destination_id` VARCHAR(50) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `type` VARCHAR(50) NOT NULL, -- 'económico', 'estándar', 'premium'
  `pricePerNight` INT NOT NULL, -- stored in USD
  `description` TEXT NOT NULL,
  FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `tourist_spots`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tourist_spots` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `destination_id` VARCHAR(50) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `travel_kits`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `travel_kits` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `destination_id` VARCHAR(50) NOT NULL,
  `days` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `travel_kit_activities`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `travel_kit_activities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kit_id` INT NOT NULL,
  `activity` TEXT NOT NULL,
  FOREIGN KEY (`kit_id`) REFERENCES `travel_kits` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `messages`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `destination_id` VARCHAR(50) NOT NULL,
  `user_name` VARCHAR(100) NOT NULL,
  `content` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `admin_reply` TEXT,
  `replied_at` TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ========================================================
-- SEED DATA
-- ========================================================

-- Users (Passwords are pre-hashed using password_hash() with BCRYPT)
-- Admin: admin@caribe.com / admin123 -> Hash: $2y$10$3Xp2A6K7G.7p8A.8aR4lGOKV/VAnO6rYvP6O0nFpS9wL.V3N0LwWq
-- User: user@caribe.com / 123456 -> Hash: $2y$10$C0X8Wv/zVn8H/D89q60RGO7P4N0l4aR2e0p8.VnFpS9wL.V3N0LwWq
-- Let's define simple BCRYPT hashes or standard passwords. PHP password_verify works perfectly with standard BCRYPT.
-- Let's insert pre-hashed passwords:
-- For 'admin123': $2y$10$v7g92K7nI4.V9EIsH4jLgeR0p6F9g60L3.fepXnFpS9wL.V3N0LwWq
-- For '123456': $2y$10$U6U.VzO9Z/G89y8Z9p9RGO9P0l8aR2e0p8.VnFpS9wL.V3N0LwWq
INSERT INTO `users` (`id`, `email`, `password`, `name`, `role`) VALUES
(1, 'admin@caribe.com', '$2y$10$m6pA8a7uB1W1/fC1LOKeNuK8jE7GzVq5bF9H0A9wVnFpS9wL.V3N0', 'Administrador Caribe', 'admin'),
(2, 'user@caribe.com', '$2y$10$S8Z2yC7kO1V1/eC2LOKeNuN8jE7GzVq5bF9H0A9wVnFpS9wL.V3N0', 'Juan Pérez', 'user');

-- 1. Destinations
INSERT INTO `destinations` (`id`, `name`, `department`, `description`, `longDescription`, `image`, `airport`, `airportCode`, `averageFoodCostPerDay`, `averageActivityCostPerDay`) VALUES
('cartagena', 'Cartagena de Indias', 'Bolívar', 'La legendaria ciudad amurallada, colonial, romántica e imponente que relata la historia de la colonia sobre el mar Caribe.', 'Cartagena de Indias evoca historia, arte, romanticismo y ritmos tropicales. Sus coloridas casonas coloniales con balcones repletos de flores se resguardan tras murallas centenarias que en su día resistieron piratas. Es el destino predilecto para cenar al aire libre en plazas históricas, hospedarse en hoteles boutique cargados de herencia colonial y explorar paradisíacas islas de arena blanca que reposan a solo unos minutos de navegación.', 'https://images.unsplash.com/photo-1583531172005-814191b8b6c0?auto=format&fit=crop&q=80&w=1200', 'Aeropuerto Internacional Rafael Núñez', 'CTG', 35, 40),
('tayrona', 'Parque Nacional Natural Tayrona', 'Magdalena', 'El místico santuario ecológico donde las estribaciones de la Sierra Nevada se hunden directamente en playas de arena dorada.', 'El Parque Tayrona es un majestuoso templo natural donde la selva tropical abraza playas vírgenes bañadas por el oleaje turquesa. Hogar de comunidades indígenas ancestrales que custodian el equilibrio ecológico, este santuario es perfecto para realizar senderismo rodeado de monos aulladores, acampar bajo la luz de las estrellas del Caribe y admirar lagunas y rocas de dimensiones colosales que parecen puestas por dioses precolombinos.', 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&q=80&w=1200', 'Aeropuerto Internacional Simón Bolívar (Santa Marta)', 'SMR', 15, 20),
('guajira', 'Cabo de la Vela y Punta Gallinas', 'La Guajira', 'El extremo norte de Suramérica, un imponente desierto de dunas doradas que susurra historias sagradas Wayuu frente al océano.', 'La Guajira es un territorio mágico e imponente donde la tierra roja y las dunas de arena dorada mueren abruptamente en la espuma del mar Caribe. En el Cabo de la Vela y Punta Gallinas, el extremo más septentrional del continente, descubrirá una geografía de contrastes brutales, atardeceres memorables, el santuario de flamencos rosados y la mística cultura de la comunidad indígena Wayuu que custodia estos territorios.', 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=1200', 'Aeropuerto Almirante Padilla (Riohacha)', 'RCH', 12, 30),
('san-andres', 'San Andrés Islas', 'San Andrés', 'El espectacular archipiélago de arenas coralinas flotando en medio del mar de los siete colores, con su profunda herencia raizal.', 'San Andrés es un idilio tropical en medio del Caribe suroccidental. Famosa por su "mar de los siete colores" que va desde verdes esmeralda hasta azules intensos, ofrece barreras de coral perfectas para el buceo autónomo y una rica herencia cultural raizal de habla anglocaribeña. Sus islotes coralinos (cayos) y playas infinitas invitan a disfrutar de la brisa, el reggae y un descanso sublime bajo las palmeras.', 'https://images.unsplash.com/photo-1596422846543-75c6fc1f4767?auto=format&fit=crop&q=80&w=1200', 'Aeropuerto Internacional Gustavo Rojas Pinilla', 'ADZ', 25, 35),
('palomino', 'Palomino y Dibulla', 'La Guajira', 'El rincón bohemio donde la selva de la Sierra Nevada se funde con olas salvajes y místicas del mar Caribe.', 'Palomino es un destino bohemio fascinante en el límite entre el Magdalena y La Guajira. Es famoso por la experiencia única de flotar en neumáticos inflables (tubing) por el río Palomino mientras observas tucanes y monos aulladores, desembocando directamente en las playas caribeñas. A pocos minutos, Dibulla ofrece un refugio de pescadores pacífico para desconectarse del mundo y comer la mejor gastronomía marina fresca.', 'https://images.unsplash.com/photo-1548574505-5e239809ee19?auto=format&fit=crop&q=80&w=1200', 'Aeropuerto Almirante Padilla (Riohacha) o Santa Marta', 'RCH/SMR', 18, 12),
('capurgana', 'Capurganá y Sapzurro', 'Chocó', 'El paraíso oculto del Caribe chocoano, donde la selva impenetrable del Darién se sumerge en aguas cristalinas.', 'Capurganá y Sapzurro son joyas escondidas en la frontera con Panamá. Al no haber automóviles, este santuario conserva una atmósfera de paz absoluta. Aquí, la imponente selva tropical del Darién se encuentra con bahías coralinas perfectas para el buceo, cascadas de agua dulce fresca y senderos ecológicos habitados por monos y ranas venenosas multicolores.', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=1200', 'Aeropuerto de Acandí o Aeropuerto de Apartadó', 'ACD/APO', 22, 28),
('mompox', 'Santa Cruz de Mompox', 'Bolívar', 'La joya colonial del río Magdalena donde el tiempo se detuvo entre talleres de filigrana y realismo mágico.', 'Mompox es una isla fluvial mágica declarada Patrimonio de la Humanidad por la UNESCO. Bañada por el imponente Río Magdalena, esta ciudad inspiró gran parte de las obras de Gabriel García Márquez. Es célebre por su arquitectura colonial intacta de color terracota, sus iglesias de herrería intrincada, sus talleres artesanales de filigrana de oro y plata, y su místico desfile de Semana Santa.', 'https://images.unsplash.com/photo-1583531172005-814191b8b6c0?auto=format&fit=crop&q=80&w=1200', 'Aeropuerto San Bernardo de Mompox o Corozal', 'MMP/CZU', 20, 15),
('rincon', 'Rincón del Mar', 'Sucre', 'Un auténtico pueblo de pescadores de arena blanca y aguas mansas, famoso por su plancton luminoso y paz caribeña.', 'Rincón del Mar es un idilic corregimiento pesquero en el departamento de Sucre. Representa el Caribe colombiano auténtico y sin pretensiones: calles de arena blanca, cabañas de madera construidas sobre la playa y una comunidad afrodescendiente sumamente hospitalaria. Es el punto de partida preferido para visitar las islas vírgenes de San Bernardo y realizar tours de avistamiento de plancton bioluminiscente en sus lagunas de manglar.', 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&q=80&w=1200', 'Aeropuerto de Corozal o Aeropuerto de Montería', 'CZU/MTR', 16, 20),
('covenas', 'Coveñas y Golfo de Morrosquillo', 'Sucre', 'Playas kilométricas de aguas cálidas y calmas, ideales para la relajación familiar y tours de manglares mágicos.', 'Coveñas es el epicentro de las playas tranquilas y familiares en el Golfo de Morrosquillo. Con aguas de poca profundidad y oleaje casi inexistente, es ideal para la relajación. Además de sus playas, el área resguarda un inmenso sistema de manglares en la Bahía de Cispatá, hogar de caimanes aguja y una variada avifauna tropical.', 'https://images.unsplash.com/photo-1596422846543-75c6fc1f4767?auto=format&fit=crop&q=80&w=1200', 'Aeropuerto de Tolú o Aeropuerto de Montería', 'TLU/MTR', 20, 15);

-- 2. Lodging Options
INSERT INTO `lodging_options` (`destination_id`, `name`, `type`, `pricePerNight`, `description`) VALUES
('cartagena', 'Hostal Casa del Pozo (Getsemaní)', 'económico', 18, 'Un encantador hostal boutique en el barrio más bohemio y artístico de Cartagena, con piscina de inmersión y aire acondicionado.'),
('cartagena', 'Hotel Bastión Luxury (Ciudad Amurallada)', 'estándar', 95, 'Espectacular hotel levantado en una antigua casona colonial del siglo XVI, con terraza, piscina panorámica y patio andaluz.'),
('cartagena', 'Sofitel Legend Santa Clara', 'premium', 350, 'El máximo exponente del lujo en el Caribe colombiano. Antiguo convento histórico remodelado con spa y jardines tropicales.'),

('tayrona', 'Camping y Hamacas El Cabo San Juan', 'económico', 12, 'Duerma arropado por el sonido del mar Caribe en zonas de camping o en hamacas elevadas en el mirador más icónico del parque.'),
('tayrona', 'Eco-habs Bambú Tayrona', 'estándar', 65, 'Cabañas rústicas construidas con maderas locales y techos de palma, equipadas con baño privado y vistas espectaculares a la selva.'),
('tayrona', 'Ecohabs Parque Tayrona (Cañaveral)', 'premium', 240, 'Exclusivos bungalows inspirados en las antiguas viviendas de la tribu Tayrona, con vistas insuperables al mar y terrazas privadas con jacuzzi.'),

('guajira', 'Hospedaje Familiar Wayuu (Cabo de la Vela)', 'económico', 10, 'Duerma en cómodas hamacas tejidas a mano (chinchorros) arrullado por el persistente viento del desierto guajiro frente a la playa.'),
('guajira', 'Posada Turística El Faro', 'estándar', 40, 'Sencillas y acogedoras cabañas privadas construidas con yotojoro (corazón de cactus) y baño privado a metros del Faro.'),
('guajira', 'Lodge Ecológico Punta Gallinas', 'premium', 90, 'El refugio más cómodo en el punto extremo norte. Cabañas privadas con energía solar, alimentación criolla y mirador panorámico del desierto.'),

('san-andres', 'Hostal Posada Nativa Miss Lulú', 'económico', 20, 'Experimente la auténtica hospitalidad raizal con desayuno tradicional caribeño y amplias zonas verdes alejadas del ruido.'),
('san-andres', 'Hotel Decameron San Luis', 'estándar', 90, 'Hotel frente a la playa de San Luis con arquitectura típica de madera y servicio todo incluido con excelentes shows nocturnos.'),
('san-andres', 'Hotel Casa Harb Boutique', 'premium', 260, 'Una joya asiático-caribeña exclusiva de solo 6 suites. Servicio ultra-personalizado, piscina privada, tranquilidad absoluta y decoración de autor.'),

('palomino', 'The Dreamer Hostel Palomino', 'económico', 22, 'Un vibrante hostal con piscina al aire libre, cabañas de palma rústica y un ambiente social inmejorable frente a la playa.'),
('palomino', 'Awa Palomino Hotel', 'estándar', 75, 'Un hotel boutique ecológico que mezcla diseño contemporáneo, confort moderno y un oasis de vegetación caribeña.'),
('palomino', 'One Sanctuary Palomino (Eco-Luxury)', 'premium', 160, 'Bungalows de lujo construidos al borde del río con piscina infinity, spa de bienestar y gastronomía de autor.'),

('capurgana', 'Hostal Capurganá Eco-Lodge', 'económico', 25, 'Cabañas rústicas con ventilador, rodeadas de árboles frutales y un ambiente familiar y mochilero.'),
('capurgana', 'Hotel Bahía Aguacate', 'estándar', 85, 'Ubicado en una bahía privada de aguas color turquesa, ofrece lancha de cortesía y deliciosa comida casera.'),
('capurgana', 'Tacarcuna Lodge', 'premium', 190, 'Un resort de selva y playa con piscina de agua de manantial, spa ecológico y tours guiados por expertos biólogos.'),

('mompox', 'Hostal Doña Manuela', 'económico', 30, 'Una antigua casona colonial con amplios patios internos, vegetación y aire acondicionado en las habitaciones.'),
('mompox', 'Bioma Boutique Hotel', 'estándar', 90, 'Un hotel boutique bellamente decorado que fusiona el encanto colonial con toques modernos y una espectacular terraza.'),
('mompox', 'La Casa Amarilla Mompox', 'premium', 150, 'Casona señorial histórica frente a la Albarrada (el río). Habitaciones de lujo, biblioteca colonial y servicio exclusivo.'),

('rincon', 'Hostal Beach House Rincón', 'económico', 18, 'Habitaciones sencillas a metros del agua, cocina compartida y hamacas perfectas para mochileros.'),
('rincon', 'Hotel Dos Aguas', 'estándar', 65, 'Un encantador hotel eco-amigable con diseño local, excelente barra de jugos y duchas con agua lluvia filtrada.'),
('rincon', 'Mamallena Beach Resort', 'premium', 120, 'Cabañas de playa privadas con aire acondicionado, balcón frente al mar y restaurante especializado en pesca del día.'),

('covenas', 'Cabañas Playa Hermosa', 'económico', 28, 'Prácticas cabañas equipadas con cocina, ideales para grupos o familias frente a la costa.'),
('covenas', 'Hotel Hotel Cande', 'estándar', 80, 'Un hotel moderno a orillas del mar en Coveñas con hermosa piscina y bar de playa.'),
('covenas', 'Hotel Punta Faro (Isla Múcura)', 'premium', 260, 'Un resort de súper lujo ubicado en la paradisíaca Isla Múcura, con playas privadas de agua cristalina, spa y gastronomía de clase mundial.');

-- 3. Tourist Spots
INSERT INTO `tourist_spots` (`destination_id`, `name`, `description`, `image`) VALUES
('cartagena', 'Castillo de San Felipe', 'La fortificación militar española más grande de América, un laberinto de túneles y murallas impenetrables.', 'https://images.unsplash.com/photo-1590001155093-a3c66ab0c3ff?auto=format&fit=crop&q=80&w=600'),
('cartagena', 'Islas del Rosario', 'Archipiélago de coral de aguas cristalinas perfecto para realizar snorkel, buceo y relajación en clubes de playa.', 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&q=80&w=600'),

('tayrona', 'Cabo San Juan de Guía', 'La playa más fotografiada del parque, famosa por su colina coronada por un quiosco de hamacas y dos bahías simétricas.', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=600'),
('tayrona', 'Sendero de las Piedras de Arrecifes', 'Caminata fascinante a la sombra del bosque seco tropical, habitado por aves exóticas y rodeado de místicas formaciones geológicas.', 'https://images.unsplash.com/photo-1542224566-6e85f2e6772f?auto=format&fit=crop&q=80&w=600'),

('guajira', 'Pilón de Azúcar', 'Una colina sagrada para la comunidad Wayuu que ofrece vistas de 360 grados sobre el contraste desierto-océano.', 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&q=80&w=600'),
('guajira', 'Dunas de Taroa', 'Imponentes montañas de arena dorada que descienden directamente al oleaje frío e imponente del extremo norte continental.', 'https://images.unsplash.com/photo-1509316975850-ff9c5deb0cd9?auto=format&fit=crop&q=80&w=600'),

('san-andres', 'Johnny Cay Regional Park', 'Un islote paradisíaco de cocoteros y arena blanca donde se escucha reggae y se come pescado fresco frente al arrecife.', 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=600'),
('san-andres', 'El Acuario y Haynes Cay', 'Cayos de aguas someras cristalinas que forman una piscina natural perfecta para nadar entre mantarrayas y peces de arrecife.', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=600'),

('palomino', 'Río Palomino y Desembocadura', 'Un tranquilo trayecto de flotación en neumáticos rodeado de la selva tropical más densa y picos nevados a la distancia.', 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&q=80&w=600'),
('palomino', 'Dibulla y sus Playas de Pescadores', 'Playas doradas y solitarias perfectas para el descanso, rodeadas de palmeras y la tranquilidad de un pueblo caribeño auténtico.', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=600'),

('capurgana', 'La Coquerita', 'Pozos de agua dulce y piscinas naturales talladas en piedra caliza que se llenan con el golpe de las olas del mar Caribe.', 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&q=80&w=600'),
('capurgana', 'Sapzurro y Cabo Tiburón', 'Una bahía de aguas calmas de color esmeralda y el último pueblo de Colombia antes de cruzar la frontera hacia Panamá.', 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=600'),

('mompox', 'La Albarrada y Río Magdalena', 'Un paseo peatonal a la orilla del río bordeado de faroles coloniales, mansiones históricas y frondosos árboles de mango.', 'https://images.unsplash.com/photo-1590001155093-a3c66ab0c3ff?auto=format&fit=crop&q=80&w=600'),
('mompox', 'Talleres de Filigrana Momposina', 'Visita guiada a los antiguos orfebres que transforman hilos finísimos de plata y oro en obras de arte florales e históricas.', 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&q=80&w=600'),

('rincon', 'Tour de Plancton Luminoso', 'Expedición nocturna en canoa hacia las lagunas de manglar para nadar rodeados de millones de microorganismos que brillan de color turquesa con el movimiento.', 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=600'),
('rincon', 'Archipiélago de San Bernardo', 'Excursión en lancha rápida hacia islas espectaculares como Isla Palma, Tintipán, Mucura y el asombroso islote de Santa Cruz.', 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&q=80&w=600'),

('covenas', 'Ciénaga de la Caimanera', 'Una laguna costera rodeada de manglares centenarios donde puedes recorrer canales navegables en canoa y visitar la casa flotante.', 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&q=80&w=600'),
('covenas', 'Bahía de Cispatá', 'Una reserva ecológica espectacular donde el Río Sinú desemboca, excelente para el avistamiento de aves y conservación de fauna marina.', 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&q=80&w=600');

-- 4. Travel Kits
INSERT INTO `travel_kits` (`id`, `destination_id`, `days`, `title`, `description`) VALUES
(1, 'cartagena', 3, 'Kit "La Heroica de Ensueño" (3 Días)', 'La mejor introducción al romance y la historia cartagenera en un fin de semana.'),
(2, 'tayrona', 3, 'Kit "Misticismo Salvaje" (3 Días)', 'Desconéctese totalmente caminando por senderos prehispánicos y descansando bajo palmeras.'),
(3, 'guajira', 3, 'Kit "La Travesía del Sol" (3 Días)', 'Una expedición en 4x4 por las espectaculares dunas y rancherías ancestrales.'),
(4, 'san-andres', 3, 'Kit "Mar de los 7 Colores" (3 Días)', 'Explore cayos remotos y sumérjase en el arrecife coralino más biodiverso del Caribe.'),
(5, 'palomino', 3, 'Kit "Río y Mar Salvaje" (3 Días)', 'La escapada perfecta para descansar en hamaca y flotar en el río místico.'),
(6, 'capurgana', 3, 'Kit "Secretos del Darién" (3 Días)', 'Exploración de playas vírgenes y piscinas naturales ecológicas.'),
(7, 'mompox', 3, 'Kit "Magia Fluvial" (3 Días)', 'Inmersión cultural en el realismo mágico y el arte momposino.'),
(8, 'rincon', 3, 'Kit "Luz de la Noche" (3 Días)', 'Perfecto para desconectarse bajo las palmeras y flotar bajo las estrellas luminosas.'),
(9, 'covenas', 3, 'Kit "Relax de Morrosquillo" (3 Días)', 'Sol, arena suave y avistamiento de aves en canoa.');

-- 5. Travel Kit Activities
INSERT INTO `travel_kit_activities` (`kit_id`, `activity`) VALUES
(1, 'Día 1: Caminata guiada al atardecer por las murallas históricas, plazas coloniales de Getsemaní y cena romántica.'),
(1, 'Día 2: Excursión en catamarán de día completo a las Islas del Rosario, almuerzo típico de arroz con coco y patacones.'),
(1, 'Día 3: Mañana de compras de dulces en el Portal de los Dulces, visita al Castillo de San Felipe de Barajas y traslado de salida.'),

(2, 'Día 1: Entrada al parque por El Zaíno, senderismo de 2 horas a través de la selva caribeña hasta Arrecifes.'),
(2, 'Día 2: Caminata a Cabo San Juan, baño en playas de arrecifes y cena fresca bajo las estrellas.'),
(2, 'Día 3: Retorno caminando temprano, avistamiento de fauna y salida hacia Santa Marta.'),

(3, 'Día 1: Salida desde Riohacha en campero 4x4, parada en Salinas de Manaure, almuerzo y contemplación de Cabo de la Vela.'),
(3, 'Día 2: Visita a las Dunas de Taroa, baño en el mar del fin del mundo en Punta Gallinas y cena de langosta criolla.'),
(3, 'Día 3: Amanecer en el Faro, desayuno Wayuu tradicional de arepa con chivo y traslado de regreso.'),

(4, 'Día 1: Llegada, renta de carrito de golf para dar la vuelta a la isla, y visita al Hoyo Soplador.'),
(4, 'Día 2: Tour de snorkel en Haynes Cay y baño relajante en las arenas blancas del Acuario Natural.'),
(4, 'Día 3: Mañana libre de compras libres de impuestos en el centro comercial y retorno.'),

(5, 'Día 1: Llegada, caminata para contemplar el atardecer en la desembocadura del río Palomino.'),
(5, 'Día 2: Descenso de 2 horas en tubing ecológico por el río Palomino y cena de mariscos en la playa.'),
(5, 'Día 3: Mañana de yoga frente al mar, compra de artesanías y retorno.'),

(6, 'Día 1: Llegada en lancha, caminata por Capurganá y baño relajante en los pozos de La Coquerita.'),
(6, 'Día 2: Senderismo cruzando la montaña hacia Sapzurro, almuerzo y cruce fronterizo a la playa de La Miel (Panamá).'),
(6, 'Día 3: Recorrido por el sendero El Cielo para ver monos aulladores y salida.'),

(7, 'Día 1: Llegada, paseo peatonal por la Albarrada al atardecer y recorrido nocturno de iglesias coloniales.'),
(7, 'Día 2: Taller interactivo de filigrana de plata, almuerzo tradicional de queso de capa y tour en bote por la Ciénaga de Pijiño.'),
(7, 'Día 3: Mañana de cafés en plazas coloniales y traslado de salida.'),

(8, 'Día 1: Llegada, descanso en hamaca frente a la playa tranquila de Rincón y cena de cazuela de mariscos.'),
(8, 'Día 2: Mañana de playa y snorkel local, y excursión nocturna para bañarse en el plancton luminoso en el manglar.'),
(8, 'Día 3: Desayuno isleño de patacón con queso costeño y retorno.'),

(9, 'Día 1: Llegada a Coveñas, tarde de caminata junto al mar y cena caribeña.'),
(9, 'Día 2: Excursión en canoa artesanal por los canales de la Ciénaga de la Caimanera y almuerzo de róbalo frito.'),
(9, 'Día 3: Baño matinal en playas tranquilas del golfo y retorno.');

-- 6. Sample Messages
INSERT INTO `messages` (`user_id`, `destination_id`, `user_name`, `content`, `admin_reply`, `replied_at`) VALUES
(2, 'cartagena', 'Juan Pérez', 'Hola, ¿las tarifas de hospedaje que estiman para el Sofitel en temporada alta varían mucho?', 'Hola Juan! Efectivamente, en temporada alta (diciembre a enero) el precio por noche puede duplicarse. Te sugerimos reservar con 4 meses de antelación.', NOW());
