<?php
declare(strict_types=1);

namespace RamLab\Services;

use RamLab\Core\App;
use RamLab\Core\Database;
use RuntimeException;

/**
 * Respaldo SQL de la base de datos sin mysqldump ni terminal (hosting compartido).
 * Genera un archivo .sql.gz en storage/backups que puede restaurarse con phpMyAdmin › Importar.
 */
final class BackupService
{
    public function __construct(private readonly Database $db)
    {
    }

    public static function dir(): string
    {
        $d = App::root() . '/storage/backups';
        if (!is_dir($d)) {
            @mkdir($d, 0750, true);
            @file_put_contents($d . '/.htaccess', "Require all denied\n");
        }
        return $d;
    }

    /** @return array{filename:string, size:int} */
    public function create(?int $userId, string $reason): array
    {
        @set_time_limit(300);
        $pdo = $this->db->pdo();
        $tables = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(\PDO::FETCH_COLUMN, 0);
        $name = 'ramlab_' . gmdate('Ymd_His') . '_' . preg_replace('/[^a-z0-9]+/', '-', strtolower($reason)) . '.sql.gz';
        $path = self::dir() . '/' . $name;
        $gz = gzopen($path, 'wb6');
        if ($gz === false) {
            throw new RuntimeException('No se pudo crear el archivo de respaldo. Revise los permisos de storage/.');
        }
        gzwrite($gz, "-- RAM LAB · respaldo " . gmdate('c') . " UTC\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n");
        foreach ($tables as $t) {
            $create = $this->db->one("SHOW CREATE TABLE `$t`");
            gzwrite($gz, "DROP TABLE IF EXISTS `$t`;\n" . $create['Create Table'] . ";\n\n");
            $st = $pdo->query("SELECT * FROM `$t`");
            $batch = [];
            while ($row = $st->fetch(\PDO::FETCH_NUM)) {
                $batch[] = '(' . implode(',', array_map(static fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), $row)) . ')';
                if (count($batch) >= 200) {
                    gzwrite($gz, "INSERT INTO `$t` VALUES\n" . implode(",\n", $batch) . ";\n");
                    $batch = [];
                }
            }
            if ($batch) {
                gzwrite($gz, "INSERT INTO `$t` VALUES\n" . implode(",\n", $batch) . ";\n");
            }
            gzwrite($gz, "\n");
        }
        gzwrite($gz, "SET FOREIGN_KEY_CHECKS = 1;\n");
        gzclose($gz);
        $size = (int) filesize($path);
        try {
            $this->db->insert('backups', ['user_id' => $userId, 'filename' => $name, 'size_bytes' => $size, 'reason' => $reason, 'created_at' => $this->db->now()]);
        } catch (\Throwable) {
            // La tabla backups aún no existe si el respaldo se hace antes de la migración 0004.
        }
        return ['filename' => $name, 'size' => $size];
    }

    /** @return list<array{filename:string,size:int,mtime:int}> */
    public static function list(): array
    {
        $out = [];
        foreach (glob(self::dir() . '/*.sql.gz') ?: [] as $f) {
            $out[] = ['filename' => basename($f), 'size' => (int) filesize($f), 'mtime' => (int) filemtime($f)];
        }
        usort($out, static fn ($a, $b) => $b['mtime'] <=> $a['mtime']);
        return $out;
    }

    public static function path(string $filename): ?string
    {
        $f = basename($filename);
        $p = self::dir() . '/' . $f;
        return preg_match('/^ramlab_[0-9_]+_[a-z0-9-]+\.sql\.gz$/', $f) && is_file($p) ? $p : null;
    }
}
