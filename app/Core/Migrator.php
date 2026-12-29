<?php
declare(strict_types=1);

namespace RamLab\Core;

/** Aplica en orden los archivos SQL de database/migrations no registrados aún. */
final class Migrator
{
    public function __construct(private readonly Database $db, private readonly string $dir)
    {
    }

    public function pending(): array
    {
        $this->db->pdo()->exec('CREATE TABLE IF NOT EXISTS schema_migrations (
            migration VARCHAR(190) NOT NULL PRIMARY KEY,
            applied_at DATETIME NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $done = array_column($this->db->all('SELECT migration FROM schema_migrations'), 'migration');
        $files = glob($this->dir . '/*.sql') ?: [];
        sort($files);
        return array_values(array_filter($files, static fn ($f) => !in_array(basename($f), $done, true)));
    }

    /** @return string[] migraciones aplicadas */
    public function migrate(): array
    {
        $applied = [];
        foreach ($this->pending() as $file) {
            foreach ($this->split((string) file_get_contents($file)) as $stmt) {
                $this->db->pdo()->exec($stmt);
            }
            $this->db->insert('schema_migrations', ['migration' => basename($file), 'applied_at' => $this->db->now()]);
            $applied[] = basename($file);
        }
        return $applied;
    }

    private function split(string $sql): array
    {
        $sql = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;
        return array_values(array_filter(array_map('trim', explode(";\n", $sql . "\n")), static fn ($s) => $s !== ''));
    }
}
