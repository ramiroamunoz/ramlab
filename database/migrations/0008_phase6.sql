-- RAM LAB 0.6.0 · Fase 6 (analítica avanzada)
-- Índices para las consultas del panel de análisis: respuestas por pregunta y participantes por sesión y condición.
-- No modifica datos.

ALTER TABLE responses ADD KEY ix_resp_question (question_id);
ALTER TABLE participants ADD KEY ix_part_sess_bot (session_id, is_bot, condition_id);
