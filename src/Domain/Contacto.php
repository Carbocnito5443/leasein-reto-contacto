<?php

declare(strict_types=1);

namespace Contacto\Domain;

final readonly class Contacto
{
    private function __construct(
        public string $nombre,
        public string $email,
        public string $mensaje,
    ) {}

    /** @param array<string, mixed> $datos */
    public static function desdeDatos(array $datos): self
    {
        $nombre = self::texto($datos['nombre'] ?? null);
        $email = self::texto($datos['email'] ?? null);
        $mensaje = self::texto($datos['mensaje'] ?? null);
        $errores = [];

        if ($nombre === '') {
            $errores['nombre'] = 'Ingresa tu nombre.';
        } elseif (mb_strlen($nombre, 'UTF-8') > 120) {
            $errores['nombre'] = 'El nombre puede tener hasta 120 caracteres.';
        }

        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !preg_match('/^[A-Za-z0-9.!#$%&*+\/=?^_`{|}~\x27-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/D', $email)) {
            $errores['email'] = 'Ingresa un correo electrónico válido.';
        }

        if ($mensaje === '') {
            $errores['mensaje'] = 'Escribe un mensaje.';
        } elseif (mb_strlen($mensaje, 'UTF-8') > 2000) {
            $errores['mensaje'] = 'El mensaje puede tener hasta 2000 caracteres.';
        }

        if ($errores !== []) {
            throw new DatosContactoInvalidos($errores);
        }

        return new self($nombre, $email, $mensaje);
    }

    private static function texto(mixed $valor): string
    {
        return is_string($valor) ? (preg_replace('/^[\s\p{Z}\x{FEFF}]+|[\s\p{Z}\x{FEFF}]+$/u', '', $valor) ?? '') : '';
    }
}
