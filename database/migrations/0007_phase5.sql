-- RAM LAB 0.5.0 · Fase 5 (investigación)

-- Biblioteca: número del catálogo maestro (1 a 125), números adicionales que cubre el juego e ícono.
ALTER TABLE games
  ADD COLUMN catalog_no SMALLINT UNSIGNED NULL AFTER game_key,
  ADD COLUMN catalog_also VARCHAR(60) NULL AFTER catalog_no,
  ADD COLUMN icon VARCHAR(30) NULL AFTER catalog_also,
  ADD KEY ix_games_catalog (catalog_no);

-- Diseño experimental: forma de asignar las condiciones y referencia de aprobación ética.
ALTER TABLE experiments
  ADD COLUMN assignment ENUM('block','simple','session') NOT NULL DEFAULT 'block' AFTER purpose,
  ADD COLUMN ethics_ref VARCHAR(160) NULL AFTER assignment;

-- Asignación por sesión: toda la sesión juega una misma condición.
ALTER TABLE sessions
  ADD COLUMN condition_id BIGINT UNSIGNED NULL AFTER experiment_id,
  ADD CONSTRAINT fk_sess_cond FOREIGN KEY (condition_id) REFERENCES experiment_conditions(id) ON DELETE RESTRICT;

-- Consentimiento versionado: número de versión y autor de cada versión.
ALTER TABLE consents
  ADD COLUMN version INT UNSIGNED NOT NULL DEFAULT 1 AFTER experiment_id,
  ADD COLUMN created_by BIGINT UNSIGNED NULL AFTER body_hash;

-- Las versiones existentes quedan como 1: hasta la 0.4.0 cada experimento tenía un solo texto.

-- Registro de exportaciones: propósito de los datos exportados (docencia o investigación).
ALTER TABLE exports
  ADD COLUMN purpose ENUM('teaching','research') NULL AFTER format;
