<?php

declare(strict_types=1);

$local = is_file(__DIR__.'/local.php') ? require __DIR__.'/local.php' : [];

$opciones = [
    'host' => ['DB_HOST', '127.0.0.1'],
    'port' => ['DB_PORT', '3306'],
    'database' => ['DB_DATABASE', 'leasein_contacto'],
    'user' => ['DB_USERNAME', 'leasein_contacto_app'],
    'password' => ['DB_PASSWORD', ''],
];
$config = [];

foreach ($opciones as $clave => [$variable, $predeterminado]) {
    $valor = getenv($variable);
    $config[$clave] = $valor !== false ? $valor : ($local[$clave] ?? $predeterminado);
}

return $config;
