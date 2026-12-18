<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function get_data_dir(): string
{
    $dir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    $htaccess = $dir . DIRECTORY_SEPARATOR . '.htaccess';
    if (!file_exists($htaccess)) {
        @file_put_contents($htaccess, "Require all denied\nDeny from all\n");
    }
    return $dir;
}

function get_records_file(): string
{
    return get_data_dir() . DIRECTORY_SEPARATOR . 'applications.json';
}

function save_application(array $record): bool
{
    $file = get_records_file();
    $fp = @fopen($file, 'c+');
    if ($fp === false) {
        return false;
    }

    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }

    $contents = stream_get_contents($fp);
    $records = [];
    if (is_string($contents) && trim($contents) !== '') {
        $decoded = json_decode($contents, true);
        if (is_array($decoded)) {
            $records = $decoded;
        }
    }

    // Keep recent records bounded (last 500) for lightweight cloud hosting
    $records[$record['reference_id']] = $record;
    if (count($records) > 500) {
        $records = array_slice($records, -500, 500, true);
    }

    ftruncate($fp, 0);
    rewind($fp);
    $encoded = json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    $written = $encoded !== false && fwrite($fp, $encoded) !== false;
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    return $written;
}

function find_application(string $referenceId, string $email): ?array
{
    $file = get_records_file();
    if (!is_readable($file)) {
        return null;
    }

    $fp = @fopen($file, 'r');
    if ($fp === false) {
        return null;
    }

    flock($fp, LOCK_SH);
    $contents = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    if (!is_string($contents) || trim($contents) === '') {
        return null;
    }

    $records = json_decode($contents, true);
    if (!is_array($records)) {
        return null;
    }

    $normalizedId = strtoupper(trim($referenceId));
    $normalizedEmail = strtolower(trim($email));

    if (!isset($records[$normalizedId]) || !is_array($records[$normalizedId])) {
        return null;
    }

    $record = $records[$normalizedId];
    $recordEmail = strtolower(trim((string) ($record['email'] ?? '')));
    if (!hash_equals($recordEmail, $normalizedEmail)) {
        return null;
    }

    return $record;
}
