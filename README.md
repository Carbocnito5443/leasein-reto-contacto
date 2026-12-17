# Leasein · Formulario de contacto

Formulario responsive en HTML, CSS y JavaScript puro, con un endpoint PHP y persistencia real en MySQL. Presenta los errores por campo y muestra **Gracias por contactarnos** al confirmar el guardado.

[Abrir el formulario publicado en Railway](https://leasein-reto-contacto-production.up.railway.app/index.html)

## Inicio local

Necesitas PHP 8.2+ con `pdo_mysql` y `mbstring`, Composer 2 y MySQL 8. Crea la base `leasein_contacto` con codificación `utf8mb4`.

1. Ejecuta `composer install`.
2. En PowerShell, ejecuta `Copy-Item config/local.example.php config/local.php`. En Bash, usa `cp config/local.example.php config/local.php`.
3. Configura la conexión en `config/local.php`. Las variables `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` prevalecen sobre ese archivo.
4. Crea la tabla y levanta la web.

```sh
php database/migrate.php
php -S 127.0.0.1:8001 -t public
```

El script de migración utiliza `database/schema.sql` y se puede ejecutar varias veces. El usuario que lo ejecute necesita permiso de creación de tablas. Para operar el formulario basta el permiso de inserción en `contactos`. Abre `http://127.0.0.1:8001`.

## API y pruebas

`POST /api/contactos.php` acepta JSON con `nombre`, `email` y `mensaje`. Responde HTTP 201 si guardó el contacto y HTTP 422 con `errores` por campo si los datos son inválidos. La aplicación guarda la fecha de envío en UTC.

```powershell
composer test
Invoke-RestMethod 'http://127.0.0.1:8001/api/contactos.php' -Method Post -ContentType 'application/json' -Body '{"nombre":"Contacto demo","email":"demo@example.com","mensaje":"Consulta de prueba"}'
mysql -u root -p -D leasein_contacto -e "SELECT id, nombre, email, fecha_envio FROM contactos ORDER BY id DESC LIMIT 5"
```

En el navegador, envía el formulario vacío y comprueba los tres errores. Escribe en **Mensaje** y verifica la ayuda flotante. Envía datos ficticios válidos y comprueba la confirmación y la fila en MySQL.

## Arquitectura

- `public/` expone el formulario, sus recursos y el controlador HTTP.
- `src/Domain/` contiene los datos validados del contacto y el contrato de almacenamiento.
- `src/Application/RegistrarContacto.php` coordina la validación y el guardado.
- `src/Infrastructure/` abre la conexión y ejecuta una inserción preparada mediante PDO.

## Bloque de Elementor

El formulario funciona como bloque HTML. Para reutilizarlo, copia el contenido de `main.leasein-contact` de `public/index.html` en un widget HTML y carga `assets/contacto.css` y `assets/contacto.js` en el sitio. Configura el atributo `action` del formulario con la ruta PHP desde el mismo origen. Conserva una instancia por página o adapta los IDs si integras varias. La demo usa PHP directamente y se puede evaluar desde su URL sin instalar WordPress.

## Despliegue en Railway

1. Crea un servicio Railpack desde este repositorio y un servicio MySQL con volumen persistente.
2. En el servicio web configura `RAILPACK_PHP_ROOT_DIR=/app/public`. Mantén el arranque de PHP que detecta Railpack.
3. Vincula las variables del servicio web al servicio MySQL. Con el servicio llamado `MySQL`, las referencias son las siguientes.

```dotenv
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
```

4. Configura `php database/migrate.php` como Pre-Deploy Command y `/` como Healthcheck Path. Genera el dominio del servicio web y verifica un envío de prueba. Conserva MySQL en la red privada de Railway.

[PHP en Railpack](https://railpack.com/languages/php) · [MySQL en Railway](https://docs.railway.com/databases/mysql) · [Comando previo al despliegue](https://docs.railway.com/deployments/pre-deploy-command)
