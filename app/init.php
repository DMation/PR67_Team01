<?php
declare(strict_types=1);
session_start();
if (!isset($_SESSION['_token'])) {
    $_SESSION['_token'] = bin2hex(random_bytes(24));
}
function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function text_length(string $value): int {
    $count = preg_match_all('/./us', $value);
    return $count === false ? PHP_INT_MAX : $count;
}
function csrf_field(): string {
    return '<input type="hidden" name="_token" value="' . e($_SESSION['_token']) . '">';
}
function require_csrf(): void {
    $given = $_POST['_token'] ?? null;
    if (!is_string($given) || !hash_equals($_SESSION['_token'], $given)) {
        http_response_code(403);
        exit('Проверка формы не пройдена. Обновите страницу и повторите действие.');
    }
}
function db(): PDO {
    static $connection = null;
    if ($connection instanceof PDO) return $connection;
    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        throw new RuntimeException('Для этого проекта включите расширение pdo_sqlite в PHP. См. README.md.');
    }
    $dir = dirname(__DIR__) . '/data';
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException('Не удалось создать папку data. Проверьте право записи в папку проекта.');
    }
    $connection = new PDO('sqlite:' . $dir . '/app.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $connection->exec('PRAGMA busy_timeout = 5000');
    $exists = $connection->query("SELECT name FROM sqlite_master WHERE type='table' AND name='tickets'")->fetchColumn();
    if ($exists === false) {
        $connection->beginTransaction();
        try {
            $schema = file_get_contents(dirname(__DIR__) . '/schema.sql');
            if ($schema === false) throw new RuntimeException('Не найден schema.sql.');
            $connection->exec($schema);
            $connection->commit();
        } catch (Throwable $error) {
            $connection->rollBack();
            throw $error;
        }
    }
    return $connection;
}
$pdo = db();
