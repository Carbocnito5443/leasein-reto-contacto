<?php

declare(strict_types=1);

namespace Contacto\Application;

use Contacto\Domain\Contacto;
use Contacto\Domain\RepositorioContactos;

final readonly class RegistrarContacto
{
    public function __construct(private RepositorioContactos $contactos) {}

    /** @param array<string, mixed> $datos */
    public function ejecutar(array $datos): void
    {
        $this->contactos->guardar(Contacto::desdeDatos($datos));
    }
}
