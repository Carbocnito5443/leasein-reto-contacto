<?php

declare(strict_types=1);

use Contacto\Infrastructure\ConexionMySql;

require __DIR__.'/../vendor/autoload.php';

$esquema = file_get_contents(__DIR__.'/schema.sql');

if ($esquema === false) {
    fwrite(STDERR, "No se pudo leer database/schema.sql.\n");
    exit(1);
}

try {
    $config = require __DIR__.'/../config/database.php';
    (new ConexionMySql($config))->abrir()->exec($esquema);
    echo "Tabla contactos lista.\n";
} catch (PDOException $error) {
    fwrite(STDERR, 'No se pudo inicializar la tabla contactos. SQLSTATE: '.$error->getCode()."\n");
    exit(1);
}
