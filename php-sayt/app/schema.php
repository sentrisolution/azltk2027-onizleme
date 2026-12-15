<?php
/**
 * Entity təriflərindən verilənlər bazası sxemini yaradır (MySQL və SQLite).
 */
defined('ROOT') || exit;

function schema_column_type(array $f, string $driver): string
{
    $my = $driver !== 'sqlite';
    switch ($f['type']) {
        case 'number':
        case 'bool':
            return $my ? 'INT NOT NULL DEFAULT ' . (int)($f['default'] ?? 0) : 'INTEGER NOT NULL DEFAULT ' . (int)($f['default'] ?? 0);
        case 'select':
            if (!empty($f['table'])) {
                return $my ? 'INT NOT NULL DEFAULT 0' : 'INTEGER NOT NULL DEFAULT 0';
            }
            return $my ? "VARCHAR(100) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
        case 'datetime':
            return $my ? 'DATETIME NULL' : 'TEXT NULL';
        case 'html':
        case 'textarea':
        case 'lines':
        case 'code':
            return $my ? 'MEDIUMTEXT NULL' : 'TEXT NULL';
        case 'slug':
            return $my ? "VARCHAR(191) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
        default:
            return $my ? "VARCHAR(500) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
    }
}

/** @return string[] SQL əmrləri */
function schema_sql(array $entities, string $driver): array
{
    $my = $driver !== 'sqlite';
    $pk = $my ? 'id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'id INTEGER PRIMARY KEY AUTOINCREMENT';
    $tail = $my ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    $ts = $my ? 'DATETIME NULL' : 'TEXT NULL';
    $sql = [];

    foreach ($entities as $table => $def) {
        $cols = [$pk];
        $idx = [];
        foreach ($def['fields'] as $f) {
            $names = !empty($f['i18n']) ? array_map(fn($l) => $f['name'] . '_' . $l, array_keys(LANGS)) : [$f['name']];
            foreach ($names as $n) {
                $cols[] = $n . ' ' . schema_column_type($f, $driver);
                if ($f['type'] === 'slug') {
                    $idx[] = $n;
                }
            }
        }
        $cols[] = 'created_at ' . $ts;
        $cols[] = 'updated_at ' . $ts;
        $sql[] = "CREATE TABLE IF NOT EXISTS $table (\n  " . implode(",\n  ", $cols) . "\n)$tail";
        foreach ($idx as $c) {
            $sql[] = "CREATE INDEX idx_{$table}_{$c} ON $table ($c)";
        }
    }

    $text = $my ? 'MEDIUMTEXT NULL' : 'TEXT NULL';
    $vc = function (int $n) use ($my): string {
        return $my ? "VARCHAR($n) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
    };
    $v45 = $vc(45); $v60 = $vc(60); $v100 = $vc(100); $v150 = $vc(150); $v190 = $vc(190);
    $v200 = $vc(200); $v255 = $vc(255); $v300 = $vc(300); $v500 = $vc(500); $v5 = $vc(5);
    $int = $my ? 'INT NOT NULL DEFAULT 0' : 'INTEGER NOT NULL DEFAULT 0';

    $sql[] = "CREATE TABLE IF NOT EXISTS users (\n  $pk,\n  name $v150,\n  email $v190,\n  password $v255,\n  last_login $ts,\n  created_at $ts\n)$tail";
    $sql[] = "CREATE UNIQUE INDEX idx_users_email ON users (email)";
    $sql[] = "CREATE TABLE IF NOT EXISTS settings (\n  k " . ($my ? 'VARCHAR(100) NOT NULL PRIMARY KEY' : 'TEXT PRIMARY KEY') . ",\n  v $text\n)$tail";
    $sql[] = "CREATE TABLE IF NOT EXISTS registrations (\n  $pk,\n  reg_no $v60,\n  name $v300,\n  email $v200,\n  phone $v60,\n  data $text,\n  status $v45,\n  note $text,\n  ip $v45,\n  created_at $ts,\n  updated_at $ts\n)$tail";
    $sql[] = "CREATE INDEX idx_registrations_email ON registrations (email)";
    $sql[] = "CREATE TABLE IF NOT EXISTS login_attempts (\n  $pk,\n  ip $v45,\n  created_at $ts\n)$tail";
    $sql[] = "CREATE TABLE IF NOT EXISTS media (\n  $pk,\n  path $v500,\n  name $v300,\n  mime $v100,\n  size $int,\n  created_at $ts\n)$tail";

    return $sql;
}
