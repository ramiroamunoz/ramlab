-- RAM LAB 0.7.0 · Fase 7.1 (catálogo A completo)
-- Versión en que cada juego entró al catálogo; la biblioteca marca como «Nuevo» los de la versión instalada.
-- No modifica datos: los juegos anteriores quedan sin versión de ingreso.

ALTER TABLE games ADD COLUMN added_version VARCHAR(12) NULL AFTER icon;
