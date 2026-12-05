<?php
declare(strict_types=1);

final class Config
{
    private static ?array $databaseSettings = null;

    public static function appRoot(): string
    {
        return dirname(__DIR__, 2);
    }

    public static function databaseSettings(): array
    {
        if (self::$databaseSettings !== null) {
            return self::$databaseSettings;
        }

        $envFile = self::appRoot() . '/.env';
        if (!is_file($envFile)) {
            throw new RuntimeException('Local database configuration is missing. Create a .env file from .env.example.');
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            throw new RuntimeException('Local database configuration could not be read.');
        }

        $allowedKeys = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];
        $values = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            $separator = strpos($line, '=');
            if ($separator === false) {
                throw new RuntimeException('Local database configuration contains an invalid entry.');
            }

            $key = trim(substr($line, 0, $separator));
            if (!in_array($key, $allowedKeys, true)) {
                throw new RuntimeException('Local database configuration contains an unsupported setting.');
            }

            $values[$key] = trim(substr($line, $separator + 1));
        }

        foreach ($allowedKeys as $key) {
            if (!array_key_exists($key, $values)) {
                throw new RuntimeException('Local database configuration is incomplete.');
            }
        }

        foreach (['DB_HOST', 'DB_NAME', 'DB_USER'] as $requiredKey) {
            if ($values[$requiredKey] === '') {
                throw new RuntimeException('Local database configuration is incomplete.');
            }
        }

        self::$databaseSettings = [
            'host' => $values['DB_HOST'],
            'name' => $values['DB_NAME'],
            'user' => $values['DB_USER'],
            'password' => $values['DB_PASS'],
        ];

        return self::$databaseSettings;
    }

    public static function baseUrl(): string
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $directory = dirname($scriptName);
        return $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');
    }
}
