-- RAM LAB 0.19.0 · Diseños guardados por los docentes (Fase 7.13)
-- Un docente puede guardar la configuración de un experimento suyo (juego, parámetros y condiciones) como diseño
-- reutilizable, privado o compartido con los demás docentes e investigadores de la instalación.

CREATE TABLE user_designs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  owner_id BIGINT UNSIGNED NOT NULL,
  source_experiment_id BIGINT UNSIGNED NULL,
  game_key VARCHAR(80) NOT NULL,
  title VARCHAR(200) NOT NULL,
  design_json JSON NOT NULL,
  visibility ENUM('private','shared') NOT NULL DEFAULT 'private',
  uses INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NULL,
  KEY ix_ud_owner (owner_id),
  KEY ix_ud_visibility (visibility, created_at),
  CONSTRAINT fk_ud_owner FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT fk_ud_exp FOREIGN KEY (source_experiment_id) REFERENCES experiments(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
