<?php

declare(strict_types=1);

namespace Contacto\Domain;

interface RepositorioContactos
{
    public function guardar(Contacto $contacto): void;
}
