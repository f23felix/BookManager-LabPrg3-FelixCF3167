<?php
declare(strict_types=1);

/** PDO connection. Environment values override the private local configuration. */
final class Database
{
    public static function connect(): PDO
    {
        $local = is_file(__DIR__ . '/database.local.php') ? require __DIR__ . '/database.local.php' : [];
        $host = getenv('DB_HOST') ?: ($local['host'] ?? '127.0.0.1');
        $port = (int)(getenv('DB_PORT') ?: ($local['port'] ?? 3306));
        $name = getenv('DB_NAME') ?: ($local['name'] ?? 'dblibreria');
        $user = getenv('DB_USER') ?: ($local['user'] ?? 'root');
        $pass = getenv('DB_PASS') ?: ($local['pass'] ?? '');
        $charset = getenv('DB_CHARSET') ?: ($local['charset'] ?? 'latin1');
        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";

        return new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
