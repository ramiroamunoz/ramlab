-- RAM LAB · 0004 · Fase 2: pagos con decimales, cuestionarios y respaldos

ALTER TABLE rewards MODIFY points DECIMAL(14,2) NOT NULL;

ALTER TABLE questionnaires
  ADD COLUMN description TEXT NULL AFTER title,
  ADD COLUMN updated_at DATETIME NULL AFTER created_at;

ALTER TABLE questions
  ADD COLUMN code VARCHAR(40) NULL AFTER questionnaire_id;

ALTER TABLE experiment_questionnaires
  ADD UNIQUE KEY uq_exp_q (experiment_id, questionnaire_id, moment);

CREATE TABLE backups (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  filename VARCHAR(190) NOT NULL,
  size_bytes BIGINT UNSIGNED NOT NULL,
  reason VARCHAR(60) NOT NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_backup_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE participants
  ADD COLUMN pre_done_at DATETIME NULL AFTER consent_at,
  ADD COLUMN post_done_at DATETIME NULL AFTER pre_done_at;

-- Participantes que ya habían confirmado antes de esta versión: no tenían cuestionario previo.
UPDATE participants SET pre_done_at = consent_at WHERE consent_at IS NOT NULL;
