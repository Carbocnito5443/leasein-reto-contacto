<?php

declare(strict_types=1);

namespace Contacto\Infrastructure;

use Contacto\Domain\Contacto;
use Contacto\Domain\RepositorioContactos;

final readonly class RepositorioMySql implements RepositorioContactos
{
    public function __construct(private ConexionMySql $conexion) {}

    public function guardar(Contacto $contacto): void
    {
        $conexion = $this->conexion->abrir();
        $conexion->exec("SET time_zone = '+00:00'");

        $consulta = $conexion->prepare(
            'INSERT INTO contactos (nombre, email, mensaje) VALUES (:nombre, :email, :mensaje)',
        );
        $consulta->execute([
            'nombre' => $contacto->nombre,
            'email' => $contacto->email,
            'mensaje' => $contacto->mensaje,
        ]);
    }
}
