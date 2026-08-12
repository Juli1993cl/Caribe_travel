-- init.sql
-- Crea tabla users y tabla posts de ejemplo
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(255),
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de ejemplo para contenido
CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  body TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inserta un admin (reemplaza el hash por uno generado con password_hash)
-- Genera un hash en PHP: <?php echo password_hash('TuPassSeguro', PASSWORD_DEFAULT); ?>
-- INSERT INTO users (username, password, email, role) VALUES ('admin', '$2y$10$REPLACE_WITH_HASH', 'admin@example.com', 'admin');
