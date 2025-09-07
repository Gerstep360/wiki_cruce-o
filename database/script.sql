Base de datos:
-- =====================================================================
-- Tabla: users
-- =====================================================================
CREATE TABLE users (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  name     VARCHAR(100) NOT NULL,
  email    VARCHAR(150) UNIQUE NOT NULL,
  password VARCHAR(150) NOT NULL,
  role     ENUM('admin','escritor','visitante') DEFAULT 'visitante', -- 👉 Nuevo campo de roles
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================================
-- Tabla: categorias
-- =====================================================================
CREATE TABLE categorias (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE
);

-- =====================================================================
-- Tabla: contenidos
-- =====================================================================
CREATE TABLE contenidos (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  autor_id     INT NOT NULL,
  titulo       VARCHAR(150) NOT NULL,
  resumen      TEXT,
  cuerpo       TEXT,
  portada_url  VARCHAR(255), -- 👉 Imagen de portada
  estado       ENUM('borrador','publicado') DEFAULT 'borrador',
  created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_contenido_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id),
  CONSTRAINT fk_contenido_autor FOREIGN KEY (autor_id) REFERENCES users(id)
);
