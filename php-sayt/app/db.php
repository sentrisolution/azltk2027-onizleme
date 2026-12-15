<?php
/**
 * Sadə PDO qatı. MySQL/MariaDB (shared hosting) və SQLite dəstəklənir.
 */
defined('ROOT') || exit;

final class DB
{
    private static ?PDO $pdo = null;
    public static string $driver = 'mysql';

    public static function connect(array $c): PDO
    {
        self::$driver = $c['driver'] ?? 'mysql';
        $opts = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        if (self::$driver === 'sqlite') {
            $pdo = new PDO('sqlite:' . $c['path'], null, null, $opts);
            $pdo->exec('PRAGMA foreign_keys = ON; PRAGMA journal_mode = WAL;');
        } else {
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'] ?? 'localhost', (int)($c['port'] ?? 3306), $c['name']);
            $pdo = new PDO($dsn, $c['user'], $c['pass'], $opts);
            $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
        }
        return self::$pdo = $pdo;
    }

    public static function pdo(): PDO
    {
        if (!self::$pdo) {
            throw new RuntimeException('Database not connected');
        }
        return self::$pdo;
    }

    /** Cədvəl/sütun adlarını yoxlayır (SQL injection-dan qorunma) */
    public static function ident(string $name): string
    {
        if (!preg_match('/^[a-z_][a-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException('Invalid identifier: ' . $name);
        }
        return self::$driver === 'sqlite' ? '"' . $name . '"' : '`' . $name . '`';
    }

    public static function q(string $sql, array $params = []): PDOStatement
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::q($sql, $params)->fetchAll();
    }

    public static function row(string $sql, array $params = []): ?array
    {
        $r = self::q($sql, $params)->fetch();
        return $r === false ? null : $r;
    }

    public static function val(string $sql, array $params = [])
    {
        $v = self::q($sql, $params)->fetchColumn();
        return $v === false ? null : $v;
    }

    public static function insert(string $table, array $data): int
    {
        $cols = array_map([self::class, 'ident'], array_keys($data));
        $sql = 'INSERT INTO ' . self::ident($table) . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($data), '?')) . ')';
        self::q($sql, array_values($data));
        return (int)self::pdo()->lastInsertId();
    }

    public static function update(string $table, array $data, int $id): void
    {
        if (!$data) return;
        $sets = [];
        foreach (array_keys($data) as $k) {
            $sets[] = self::ident($k) . ' = ?';
        }
        $params = array_values($data);
        $params[] = $id;
        self::q('UPDATE ' . self::ident($table) . ' SET ' . implode(', ', $sets) . ' WHERE id = ?', $params);
    }

    public static function delete(string $table, int $id): void
    {
        self::q('DELETE FROM ' . self::ident($table) . ' WHERE id = ?', [$id]);
    }

    public static function now(): string
    {
        return date('Y-m-d H:i:s');
    }
}
