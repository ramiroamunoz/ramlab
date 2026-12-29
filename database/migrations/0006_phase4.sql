-- RAM LAB 0.4.0 · Fase 4 (psicología social)
-- Algunos experimentos clásicos de influencia social (p. ej., la conformidad de Asch) usan una
-- mayoría simulada. Este campo registra cuándo el participante vio la explicación posterior
-- (debriefing) que revela el procedimiento, como respaldo ético del experimento.
ALTER TABLE participants ADD COLUMN debriefed_at DATETIME NULL AFTER post_done_at;
