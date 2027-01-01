<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Simple one-shop database backup: poori database ki SQL file
 * storage/app/backups mein banti hai. Koi external package nahi.
 */
class DatabaseBackup
{
    public static function directory(): string
    {
        return storage_path('app/backups');
    }

    public static function keepCount(): int
    {
        return max(1, (int) config('backup.keep', 14));
    }

    /** Backup banayen, purani extra backups saaf karen, file ka naam wapas den. */
    public static function create(): string
    {
        File::ensureDirectoryExists(self::directory());

        $name = 'sanan-battery-traders-backup-'.now()->format('Y-m-d_His').'.sql';
        $path = self::directory().'/'.$name;

        // Ek hi second mein do backup hon to naam takraye nahi.
        $i = 1;
        while (File::exists($path)) {
            $name = 'sanan-battery-traders-backup-'.now()->format('Y-m-d_His').'-'.$i++.'.sql';
            $path = self::directory().'/'.$name;
        }

        File::put($path, self::dumpSql());
        self::prune();

        return $name;
    }

    /** @return array<int, array{name:string,size:int,modified:int}> newest first */
    public static function list(): array
    {
        if (! File::isDirectory(self::directory())) {
            return [];
        }

        $files = [];
        foreach (File::files(self::directory()) as $file) {
            if (strtolower($file->getExtension()) !== 'sql') {
                continue;
            }
            $files[] = [
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'modified' => $file->getMTime(),
            ];
        }

        usort($files, fn ($a, $b) => $b['modified'] <=> $a['modified']);

        return $files;
    }

    /** Sirf backup folder ke andar wali .sql file ka safe path, warna null. */
    public static function pathFor(string $name): ?string
    {
        $name = basename($name);
        if (! preg_match('/^(sanan-battery-traders-backup|backup)-[A-Za-z0-9_-]+\.sql$/', $name)) {
            return null;
        }

        $path = self::directory().'/'.$name;

        return File::exists($path) ? $path : null;
    }

    /** Download/Gmail par file hamesha Sanan naam se save ho, purani backup- wali bhi. */
    public static function downloadName(string $name): string
    {
        $name = basename($name);

        return str_starts_with($name, 'sanan-battery-traders-backup-')
            ? $name
            : preg_replace('/^backup-/', 'sanan-battery-traders-backup-', $name);
    }

    public static function delete(string $name): bool
    {
        $path = self::pathFor($name);

        return $path ? File::delete($path) : false;
    }

    /** Aakhri keepCount backups rakhen, us se purani khud saaf. */
    public static function prune(): void
    {
        foreach (array_slice(self::list(), self::keepCount()) as $old) {
            File::delete(self::directory().'/'.$old['name']);
        }
    }

    public static function dumpSql(): string
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $pdo = $connection->getPdo();

        $sql = "-- Sanan Battery Traders database backup\n"
            .'-- Date: '.now()->format('Y-m-d H:i:s')."\n"
            .'-- Database: '.$connection->getDatabaseName()."\n\n";

        if ($driver === 'mysql') {
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
            $tables = collect($connection->select('SHOW TABLES'))
                ->map(fn ($row) => array_values((array) $row)[0] ?? null)->filter();
        } elseif ($driver === 'sqlite') {
            $sql .= "PRAGMA foreign_keys=OFF;\n\n";
            $tables = collect($connection->select(
                "SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"
            ))->pluck('name');
        } else {
            $tables = collect();
        }

        foreach ($tables as $table) {
            if ($driver === 'mysql') {
                $create = $connection->selectOne("SHOW CREATE TABLE `{$table}`");
                $createSql = array_values((array) $create)[1] ?? '';
                $sql .= "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n";
            } else {
                $create = $connection->selectOne(
                    "SELECT sql FROM sqlite_master WHERE type='table' AND name = ?", [$table]
                );
                $sql .= "DROP TABLE IF EXISTS \"{$table}\";\n".($create->sql ?? '').";\n\n";
            }

            foreach ($connection->table($table)->cursor() as $row) {
                $values = collect((array) $row)->map(function ($value) use ($pdo) {
                    return $value === null ? 'NULL' : $pdo->quote((string) $value);
                })->implode(', ');
                $columns = collect(array_keys((array) $row))
                    ->map(fn ($c) => $driver === 'mysql' ? "`{$c}`" : "\"{$c}\"")
                    ->implode(', ');
                $quote = $driver === 'mysql' ? "`{$table}`" : "\"{$table}\"";
                $sql .= "INSERT INTO {$quote} ({$columns}) VALUES ({$values});\n";
            }
            $sql .= "\n";
        }

        $sql .= $driver === 'mysql' ? "SET FOREIGN_KEY_CHECKS=1;\n" : "PRAGMA foreign_keys=ON;\n";

        return $sql;
    }
}
