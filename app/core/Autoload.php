<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $basePath = dirname(__DIR__);
    $directories = [
        $basePath . '/core/',
        $basePath . '/controllers/',
        $basePath . '/models/',
    ];

    foreach ($directories as $directory) {
        $file = $directory . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
