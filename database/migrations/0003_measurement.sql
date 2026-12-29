-- RAM LAB · 0003 · Cuestionarios y diccionario de variables (interfaz en la Fase 2)

CREATE TABLE variables (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(60) NOT NULL,
  label VARCHAR(200) NOT NULL,
  dimension VARCHAR(120) NULL,
  scale ENUM('nominal','ordinal','interval','ratio') NOT NULL,
  values_json JSON NULL,
  created_at DATETIME NOT NULL,
  UNIQUE KEY uq_var_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE questionnaires (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  owner_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(200) NOT NULL,
  version INT UNSIGNED NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_q_owner FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE questions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  questionnaire_id BIGINT UNSIGNED NOT NULL,
  sort_order INT NOT NULL DEFAULT 1,
  type VARCHAR(30) NOT NULL,
  prompt TEXT NOT NULL,
  options_json JSON NULL,
  variable_code VARCHAR(60) NULL,
  show_if_json JSON NULL,
  randomize TINYINT(1) NOT NULL DEFAULT 0,
  required TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_question_q FOREIGN KEY (questionnaire_id) REFERENCES questionnaires(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE experiment_questionnaires (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  experiment_id BIGINT UNSIGNED NOT NULL,
  questionnaire_id BIGINT UNSIGNED NOT NULL,
  moment ENUM('pre','during','post') NOT NULL,
  sort_order INT NOT NULL DEFAULT 1,
  CONSTRAINT fk_eq_exp FOREIGN KEY (experiment_id) REFERENCES experiments(id) ON DELETE CASCADE,
  CONSTRAINT fk_eq_q FOREIGN KEY (questionnaire_id) REFERENCES questionnaires(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE responses (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question_id BIGINT UNSIGNED NOT NULL,
  participant_id BIGINT UNSIGNED NOT NULL,
  game_instance_id BIGINT UNSIGNED NULL,
  value_text TEXT NULL,
  value_num DECIMAL(14,4) NULL,
  rt_ms INT UNSIGNED NULL,
  created_at DATETIME(3) NOT NULL,
  UNIQUE KEY uq_response (question_id, participant_id),
  CONSTRAINT fk_resp_question FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_resp_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE RESTRICT,
  CONSTRAINT fk_resp_gi FOREIGN KEY (game_instance_id) REFERENCES game_instances(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
