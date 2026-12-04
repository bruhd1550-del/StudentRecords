<?php
declare(strict_types=1);

final class Autoload
{
    public static function register(): void
    {
        spl_autoload_register(static function (string $class): void {
            $directories = ['core', 'models', 'controllers'];

            foreach ($directories as $directory) {
                $file = Config::appRoot() . '/app/' . $directory . '/' . $class . '.php';
                if (is_file($file)) {
                    require_once $file;
                    return;
                }
            }
        });
    }
}
