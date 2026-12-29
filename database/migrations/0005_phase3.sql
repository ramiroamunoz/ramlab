-- RAM LAB 0.3.0 · Fase 3 (mercados y marketing)
-- Los juegos por eventos (subastas de reloj y doble subasta) registran muchas decisiones por ronda.
-- Este índice permite reconstruir en orden cronológico el libro de órdenes de cada período.
ALTER TABLE decisions ADD INDEX ix_decisions_round_time (round_id, created_at);
