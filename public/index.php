<?php
declare(strict_types=1);

session_start();
require_once dirname(__DIR__) . '/app/core/Config.php';
require_once dirname(__DIR__) . '/app/core/Autoload.php';

Autoload::register();
(new App())->run();