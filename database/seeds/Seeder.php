<?php
declare(strict_types=1);

namespace RamLab\Database;

use RamLab\Core\Database;

/** Datos base: roles, permisos, categorías del catálogo y perfiles de agentes. */
final class Seeder
{
    public static function run(Database $db): void
    {
        $now = $db->now();
        $roles = [
            'admin'        => 'Administrador',
            'docente'      => 'Docente',
            'investigador' => 'Investigador',
        ];
        foreach ($roles as $slug => $name) {
            $db->run('INSERT IGNORE INTO roles (slug, name) VALUES (?, ?)', [$slug, $name]);
        }

        $perms = [
            'users.manage'        => ['Administrar usuarios', ['admin']],
            'games.manage'        => ['Administrar el catálogo de juegos', ['admin']],
            'audit.view'          => ['Consultar la auditoría', ['admin']],
            'experiments.create'  => ['Crear y configurar experimentos', ['admin', 'docente', 'investigador']],
            'sessions.run'        => ['Abrir, supervisar y cerrar sesiones', ['admin', 'docente', 'investigador']],
            'results.export'      => ['Exportar resultados', ['admin', 'docente', 'investigador']],
            'research.design'     => ['Diseñar experimentos de investigación (semilla, consentimiento)', ['admin', 'investigador']],
        ];
        foreach ($perms as $slug => [$name, $for]) {
            $db->run('INSERT IGNORE INTO permissions (slug, name) VALUES (?, ?)', [$slug, $name]);
            $pid = $db->value('SELECT id FROM permissions WHERE slug = ?', [$slug]);
            foreach ($for as $r) {
                $rid = $db->value('SELECT id FROM roles WHERE slug = ?', [$r]);
                $db->run('INSERT IGNORE INTO permission_role (permission_id, role_id) VALUES (?, ?)', [$pid, $rid]);
            }
        }

        $cats = [
            'A' => 'Economía experimental y teoría de juegos',
            'B' => 'Mercados, competencia y subastas',
            'C' => 'Psicología económica y sesgos cognitivos',
            'D' => 'Psicología social y comportamiento colectivo',
            'E' => 'Marketing y comportamiento del consumidor',
            'F' => 'Comportamiento organizacional y negociación',
            'G' => 'Investigación social y decisiones públicas',
        ];
        $i = 1;
        foreach ($cats as $code => $name) {
            $db->run('INSERT IGNORE INTO game_categories (code, name, sort_order) VALUES (?, ?, ?)', [$code, $name, $i++]);
        }

        $bots = [
            'fair'      => ['Equitativo', 'fair', 'Tiende al reparto igualitario; rechaza propuestas claramente desiguales.'],
            'rational'  => ['Racional (maximizador)', 'rational', 'Maximiza su ganancia monetaria inmediata según el equilibrio teórico del juego.'],
            'threshold' => ['Umbral configurable', 'threshold', 'Decide con umbrales que fija el docente en la configuración del experimento.'],
            'random'    => ['Aleatorio', 'random', 'Elige al azar dentro de las acciones válidas, con la semilla del experimento.'],
        ];
        foreach ($bots as $key => [$name, $base, $desc]) {
            $db->run(
                'INSERT IGNORE INTO bot_profiles (profile_key, name, base_strategy, description, created_at) VALUES (?, ?, ?, ?, ?)',
                [$key, $name, $base, $desc, $now]
            );
        }
    }
}
