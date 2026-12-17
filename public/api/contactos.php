<?php

declare(strict_types=1);

use Contacto\Application\RegistrarContacto;
use Contacto\Domain\DatosContactoInvalidos;
use Contacto\Infrastructure\ConexionMySql;
use Contacto\Infrastructure\RepositorioMySql;

ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function responder(int $estado, array $payload): never
{
    http_response_code($estado);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    responder(405, ['mensaje' => 'Usa el método POST para enviar el formulario.']);
}

$tipo = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0]));
if ($tipo !== 'application/json') {
    responder(415, ['mensaje' => 'Envía los datos en formato JSON.']);
}

$limite = 32768;
$cuerpo = file_get_contents('php://input', false, null, 0, $limite + 1);
if ($cuerpo === false) {
    responder(400, ['mensaje' => 'No se pudieron leer los datos.']);
}
if (strlen($cuerpo) > $limite) {
    responder(413, ['mensaje' => 'El formulario supera el tamaño permitido.']);
}

try {
    $datos = json_decode($cuerpo, false, 16, JSON_THROW_ON_ERROR);
} catch (JsonException) {
    responder(400, ['mensaje' => 'El cuerpo JSON es inválido.']);
}

if (!$datos instanceof stdClass) {
    responder(400, ['mensaje' => 'Envía un objeto con nombre, email y mensaje.']);
}

try {
    $raiz = dirname(__DIR__, 2);
    require $raiz.'/vendor/autoload.php';
    $config = require $raiz.'/config/database.php';
    $registrar = new RegistrarContacto(new RepositorioMySql(new ConexionMySql($config)));
    $registrar->ejecutar(get_object_vars($datos));
    responder(201, ['mensaje' => 'Gracias por contactarnos']);
} catch (DatosContactoInvalidos $error) {
    responder(422, ['mensaje' => $error->getMessage(), 'errores' => $error->errores]);
} catch (PDOException $error) {
    error_log('No se pudo guardar el contacto. SQLSTATE: '.$error->getCode());
    responder(503, ['mensaje' => 'No pudimos guardar tu mensaje. Intenta de nuevo en unos minutos.']);
} catch (Throwable $error) {
    error_log('Error en el formulario de contacto: '.$error::class);
    responder(500, ['mensaje' => 'Ocurrió un error al enviar el mensaje. Intenta de nuevo.']);
}
