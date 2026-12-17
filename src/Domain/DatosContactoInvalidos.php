<?php

declare(strict_types=1);

namespace Contacto\Domain;

use DomainException;

final class DatosContactoInvalidos extends DomainException
{
    /** @param array<string, string> $errores */
    public function __construct(public readonly array $errores)
    {
        parent::__construct('Revisa los campos indicados.');
    }
}
