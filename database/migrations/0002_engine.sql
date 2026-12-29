-- RAM LAB · 0002 · Diseño, ejecución y registro experimental
-- Nota: la tabla de grupos se llama exp_groups porque GROUPS es palabra reservada en MySQL 8.

CREATE TABLE bot_profiles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  profile_key VARCHAR(60) NOT NULL,
  name VARCHAR(120) NOT NULL,
  base_strategy VARCHAR(60) NOT NULL,
  params_json JSON NULL,
  description TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  UNIQUE KEY uq_bot_profile (profile_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bot_rules (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  bot_profile_id BIGINT UNSIGNED NOT NULL,
  game_id BIGINT UNSIGNED NULL,
  condition_json JSON NULL,
  action_json JSON NOT NULL,
  priority INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_br_profile FOREIGN KEY (bot_profile_id) REFERENCES bot_profiles(id) ON DELETE CASCADE,
  CONSTRAINT fk_br_game FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE experiments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  owner_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  purpose ENUM('teaching','research') NOT NULL DEFAULT 'teaching',
  status ENUM('draft','locked','archived') NOT NULL DEFAULT 'draft',
  seed BIGINT UNSIGNED NOT NULL,
  config_snapshot_json JSON NULL,
  config_hash CHAR(64) NULL,
  locked_at DATETIME NULL,
  duplicated_from BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NULL,
  KEY ix_exp_owner (owner_id, created_at),
  CONSTRAINT fk_exp_owner FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE experiment_conditions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  experiment_id BIGINT UNSIGNED NOT NULL,
  code VARCHAR(40) NOT NULL,
  label VARCHAR(160) NOT NULL,
  params_override_json JSON NULL,
  weight INT UNSIGNED NOT NULL DEFAULT 1,
  UNIQUE KEY uq_cond (experiment_id, code),
  CONSTRAINT fk_cond_exp FOREIGN KEY (experiment_id) REFERENCES experiments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE experiment_games (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  experiment_id BIGINT UNSIGNED NOT NULL,
  game_version_id BIGINT UNSIGNED NOT NULL,
  game_configuration_id BIGINT UNSIGNED NULL,
  params_json JSON NOT NULL,
  sort_order INT NOT NULL DEFAULT 1,
  CONSTRAINT fk_eg_exp FOREIGN KEY (experiment_id) REFERENCES experiments(id) ON DELETE CASCADE,
  CONSTRAINT fk_eg_version FOREIGN KEY (game_version_id) REFERENCES game_versions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_eg_conf FOREIGN KEY (game_configuration_id) REFERENCES game_configurations(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE consents (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  experiment_id BIGINT UNSIGNED NOT NULL,
  body TEXT NOT NULL,
  body_hash CHAR(64) NOT NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_consent_exp FOREIGN KEY (experiment_id) REFERENCES experiments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sessions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  experiment_id BIGINT UNSIGNED NOT NULL,
  access_code CHAR(6) NOT NULL,
  label VARCHAR(160) NULL,
  status ENUM('open','running','paused','closed','archived') NOT NULL DEFAULT 'open',
  max_participants INT UNSIGNED NOT NULL DEFAULT 60,
  seed BIGINT UNSIGNED NOT NULL,
  opened_at DATETIME NOT NULL,
  closed_at DATETIME NULL,
  created_by BIGINT UNSIGNED NOT NULL,
  UNIQUE KEY uq_sessions_code (access_code),
  KEY ix_sessions_exp (experiment_id),
  CONSTRAINT fk_sess_exp FOREIGN KEY (experiment_id) REFERENCES experiments(id) ON DELETE RESTRICT,
  CONSTRAINT fk_sess_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE participants (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  session_id BIGINT UNSIGNED NOT NULL,
  code VARCHAR(12) NOT NULL,
  token_hash CHAR(64) NULL,
  condition_id BIGINT UNSIGNED NULL,
  consent_id BIGINT UNSIGNED NULL,
  consent_at DATETIME NULL,
  is_bot TINYINT(1) NOT NULL DEFAULT 0,
  bot_profile_id BIGINT UNSIGNED NULL,
  status ENUM('joined','playing','waiting','finished','excluded') NOT NULL DEFAULT 'joined',
  joined_at DATETIME NOT NULL,
  last_seen_at DATETIME NULL,
  UNIQUE KEY uq_part_code (session_id, code),
  UNIQUE KEY uq_part_token (token_hash),
  KEY ix_part_seen (session_id, last_seen_at),
  CONSTRAINT fk_part_sess FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_part_cond FOREIGN KEY (condition_id) REFERENCES experiment_conditions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_part_consent FOREIGN KEY (consent_id) REFERENCES consents(id) ON DELETE RESTRICT,
  CONSTRAINT fk_part_bot FOREIGN KEY (bot_profile_id) REFERENCES bot_profiles(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE exp_groups (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  session_id BIGINT UNSIGNED NOT NULL,
  condition_id BIGINT UNSIGNED NULL,
  label VARCHAR(40) NOT NULL,
  size INT UNSIGNED NOT NULL,
  CONSTRAINT fk_grp_sess FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_grp_cond FOREIGN KEY (condition_id) REFERENCES experiment_conditions(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE exp_group_members (
  group_id BIGINT UNSIGNED NOT NULL,
  participant_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (group_id, participant_id),
  CONSTRAINT fk_gm_group FOREIGN KEY (group_id) REFERENCES exp_groups(id) ON DELETE CASCADE,
  CONSTRAINT fk_gm_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE game_instances (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  session_id BIGINT UNSIGNED NOT NULL,
  experiment_game_id BIGINT UNSIGNED NOT NULL,
  status ENUM('waiting','running','finished','aborted') NOT NULL DEFAULT 'waiting',
  current_round INT UNSIGNED NOT NULL DEFAULT 0,
  params_json JSON NOT NULL,
  state_json JSON NULL,
  seed BIGINT UNSIGNED NOT NULL,
  version INT UNSIGNED NOT NULL DEFAULT 1,
  started_at DATETIME NULL,
  finished_at DATETIME NULL,
  UNIQUE KEY uq_gi (session_id, experiment_game_id),
  CONSTRAINT fk_gi_sess FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_gi_eg FOREIGN KEY (experiment_game_id) REFERENCES experiment_games(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rounds (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  game_instance_id BIGINT UNSIGNED NOT NULL,
  round_no INT UNSIGNED NOT NULL,
  status ENUM('open','resolved') NOT NULL DEFAULT 'open',
  state_json JSON NOT NULL,
  started_at DATETIME(3) NOT NULL,
  resolved_at DATETIME(3) NULL,
  UNIQUE KEY uq_round (game_instance_id, round_no),
  CONSTRAINT fk_round_gi FOREIGN KEY (game_instance_id) REFERENCES game_instances(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pairings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  round_id BIGINT UNSIGNED NOT NULL,
  participant_id BIGINT UNSIGNED NOT NULL,
  group_key INT UNSIGNED NOT NULL,
  role VARCHAR(40) NOT NULL,
  UNIQUE KEY uq_pairing (round_id, participant_id),
  KEY ix_pairing_group (round_id, group_key),
  CONSTRAINT fk_pair_round FOREIGN KEY (round_id) REFERENCES rounds(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pair_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE decisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  round_id BIGINT UNSIGNED NOT NULL,
  participant_id BIGINT UNSIGNED NOT NULL,
  group_key INT UNSIGNED NOT NULL,
  role VARCHAR(40) NOT NULL,
  action_type VARCHAR(40) NOT NULL,
  payload_json JSON NOT NULL,
  value_num DECIMAL(14,4) NULL,
  rt_ms INT UNSIGNED NULL,
  origin ENUM('human','bot','timeout') NOT NULL DEFAULT 'human',
  idempotency_key CHAR(36) NULL,
  created_at DATETIME(3) NOT NULL,
  UNIQUE KEY uq_decision (round_id, participant_id, action_type),
  UNIQUE KEY uq_decision_idem (idempotency_key),
  KEY ix_decision_group (round_id, group_key),
  CONSTRAINT fk_dec_round FOREIGN KEY (round_id) REFERENCES rounds(id) ON DELETE RESTRICT,
  CONSTRAINT fk_dec_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE proposals (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  round_id BIGINT UNSIGNED NOT NULL,
  from_participant_id BIGINT UNSIGNED NOT NULL,
  to_participant_id BIGINT UNSIGNED NULL,
  payload_json JSON NOT NULL,
  status ENUM('pending','accepted','rejected','expired') NOT NULL DEFAULT 'pending',
  created_at DATETIME(3) NOT NULL,
  CONSTRAINT fk_prop_round FOREIGN KEY (round_id) REFERENCES rounds(id) ON DELETE RESTRICT,
  CONSTRAINT fk_prop_from FOREIGN KEY (from_participant_id) REFERENCES participants(id) ON DELETE RESTRICT,
  CONSTRAINT fk_prop_to FOREIGN KEY (to_participant_id) REFERENCES participants(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rewards (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  round_id BIGINT UNSIGNED NOT NULL,
  participant_id BIGINT UNSIGNED NOT NULL,
  group_key INT UNSIGNED NOT NULL,
  points BIGINT NOT NULL,
  rule VARCHAR(80) NOT NULL,
  created_at DATETIME(3) NOT NULL,
  UNIQUE KEY uq_reward (round_id, participant_id),
  CONSTRAINT fk_rew_round FOREIGN KEY (round_id) REFERENCES rounds(id) ON DELETE RESTRICT,
  CONSTRAINT fk_rew_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE experiment_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  experiment_id BIGINT UNSIGNED NOT NULL,
  session_id BIGINT UNSIGNED NULL,
  game_instance_id BIGINT UNSIGNED NULL,
  participant_id BIGINT UNSIGNED NULL,
  event_type VARCHAR(60) NOT NULL,
  payload_json JSON NULL,
  occurred_at DATETIME(3) NOT NULL,
  KEY ix_events_exp (experiment_id, occurred_at),
  KEY ix_events_gi (game_instance_id),
  CONSTRAINT fk_ev_exp FOREIGN KEY (experiment_id) REFERENCES experiments(id) ON DELETE RESTRICT,
  CONSTRAINT fk_ev_sess FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_ev_gi FOREIGN KEY (game_instance_id) REFERENCES game_instances(id) ON DELETE RESTRICT,
  CONSTRAINT fk_ev_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE exports (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  experiment_id BIGINT UNSIGNED NOT NULL,
  format VARCHAR(10) NOT NULL,
  filters_json JSON NULL,
  rows_count INT UNSIGNED NOT NULL DEFAULT 0,
  checksum CHAR(64) NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_exports_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT fk_exports_exp FOREIGN KEY (experiment_id) REFERENCES experiments(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
