<?php

declare(strict_types=1);

namespace Contacto\Infrastructure;

use PDO;

final readonly class ConexionMySql
{
    /** @param array{host: string, port: string, database: string, user: string, password: string} $config */
    public function __construct(private array $config) {}

    public function abrir(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $this->config['host'],
            $this->config['port'],
            $this->config['database'],
        );

        return new PDO($dsn, $this->config['user'], $this->config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    }
}
