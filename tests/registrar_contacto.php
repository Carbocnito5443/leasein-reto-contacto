<?php

declare(strict_types=1);

use Contacto\Application\RegistrarContacto;
use Contacto\Domain\Contacto as MensajeContacto;
use Contacto\Domain\DatosContactoInvalidos;
use Contacto\Domain\RepositorioContactos;

require __DIR__.'/../vendor/autoload.php';

$repositorio = new class implements RepositorioContactos {
    public array $guardados = [];

    public function guardar(MensajeContacto $contacto): void
    {
        $this->guardados[] = $contacto;
    }
};
$registrar = new RegistrarContacto($repositorio);

try {
    $registrar->ejecutar(['nombre' => "\u{00A0}", 'email' => 'mal@correo', 'mensaje' => ['texto']]);
    throw new RuntimeException('Se aceptaron datos inválidos.');
} catch (DatosContactoInvalidos $error) {
    if (array_keys($error->errores) !== ['nombre', 'email', 'mensaje'] || $repositorio->guardados !== []) {
        throw new RuntimeException('La validación debe informar todos los errores sin guardar.');
    }
}

$registrar->ejecutar([
    'nombre' => '  María López ',
    'email' => 'maria+demo@example.com ',
    'mensaje' => '  Me interesa alquilar equipos.  ',
]);

$contacto = $repositorio->guardados[0] ?? null;
if (count($repositorio->guardados) !== 1 || $contacto?->nombre !== 'María López' ||
    $contacto->email !== 'maria+demo@example.com' || $contacto->mensaje !== 'Me interesa alquilar equipos.') {
    throw new RuntimeException('El mensaje debe guardarse una vez con los datos limpios.');
}

echo "Validación y registro de contacto correctos.\n";
