-- RAM LAB 0.12.0 · Canal de mensajes entre participantes (Fase 7.6)
-- Cada mensaje pertenece a una ronda, a un grupo y a un canal (todo el grupo o un equipo dentro del grupo).
-- Los mensajes son datos de investigación: se conservan con el resto de los registros y se exportan aparte.

CREATE TABLE chat_messages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  session_id BIGINT UNSIGNED NOT NULL,
  round_id BIGINT UNSIGNED NOT NULL,
  group_key VARCHAR(20) NOT NULL,
  channel VARCHAR(30) NOT NULL,
  participant_id BIGINT UNSIGNED NOT NULL,
  body VARCHAR(600) NOT NULL,
  created_at DATETIME(3) NOT NULL,
  KEY ix_chat_read (round_id, group_key, channel, id),
  KEY ix_chat_session (session_id, id),
  CONSTRAINT fk_chat_sess FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE RESTRICT,
  CONSTRAINT fk_chat_round FOREIGN KEY (round_id) REFERENCES rounds(id) ON DELETE RESTRICT,
  CONSTRAINT fk_chat_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
