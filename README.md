# Pharma Control

Sistema ERP/POS para farmacias y droguerías: inventario por lotes con control de
vencimientos (FEFO), punto de venta con cajas, compras a proveedores, pacientes y
recetas, mermas, alertas y reportes de ventas, rentabilidad y análisis ABC.

Construido con Laravel 13, PHP 8.3, Tailwind CSS 4 y Vite.

## Requisitos

- PHP 8.3 o superior con las extensiones `pdo_sqlite` (o `pdo_mysql`), `mbstring`, `xml`, `zip`, `gd`
- Composer 2
- Node.js 20 o superior y npm

## Instalación rápida

```bash
composer install
```

```bash
cp .env.example .env
```

```bash
php artisan key:generate
```

```bash
touch database/database.sqlite
```

```bash
php artisan migrate --seed
```

```bash
npm install
```

```bash
npm run build
```

```bash
php artisan serve
```

Abrir <http://localhost:8000>.

## Usuarios de demostración

Los crea `php artisan migrate --seed`. La contraseña de todos es `password`.
Se puede iniciar sesión con el correo o con el código de empleado.

| Rol           | Correo                           | Código   |
|---------------|----------------------------------|----------|
| Administrador | admin@pharmacontrol.com          | PC-00001 |
| Farmacéutico  | sarah.connor@pharmacontrol.com   | PC-00002 |
| Cajero        | maria.cajera@pharmacontrol.com   | PC-00005 |

**Antes de entregar a un cliente:** cambie estas contraseñas o instale sin datos de
prueba (`php artisan migrate` sin `--seed`) y cree el administrador con
`php artisan tinker`.

## Roles

| Módulo                                   | Admin | Farmacéutico | Cajero |
|------------------------------------------|:-----:|:------------:|:------:|
| Punto de venta (requiere caja abierta)   |  ✔    |      ✔       |   ✔    |
| Inventario, lotes, pacientes, recetas    |  ✔    |      ✔       |        |
| Alertas, mermas, anular ventas           |  ✔    |      ✔       |        |
| Reporte de ventas y vencimientos         |  ✔    |      ✔       |        |
| Cajas, compras, proveedores, categorías  |  ✔    |              |        |
| Usuarios, ajustes de inventario          |  ✔    |              |        |
| Rentabilidad y análisis ABC              |  ✔    |              |        |

## Flujo de caja

1. El administrador crea la caja en **Caja** y la asigna a un usuario.
2. El administrador la **abre** con el monto inicial en efectivo.
3. El usuario asignado vende desde **POS - Ventas**. Cada venta descuenta stock
   del lote elegido y se registra en los totales de la caja.
4. Al final del turno el administrador la **cierra** indicando el efectivo contado;
   el sistema calcula la diferencia.

Las ventas se pueden anular (admin o farmacéutico): el stock vuelve al lote y, si
la caja sigue abierta, se descuenta de sus totales.

## Alertas automáticas

Los comandos `alerts:check-expirations` y `alerts:check-stock` generan alertas de
vencimiento y de stock bajo. Están programados a diario (06:00 y 06:30). Para que
corran en producción, agregue al cron del servidor:

```
* * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

## Puesta en producción

En `.env`:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://su-dominio.com
APP_TIMEZONE=America/Bogota
```

Para MySQL cambie `DB_CONNECTION=mysql` y complete `DB_HOST`, `DB_DATABASE`,
`DB_USERNAME` y `DB_PASSWORD`. Luego:

```bash
composer install --no-dev --optimize-autoloader
```

```bash
php artisan migrate --force
```

```bash
npm ci && npm run build
```

```bash
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

```bash
php artisan storage:link
```

El servidor web debe apuntar a la carpeta `public/`.

## Pruebas

```bash
php artisan test
```

Incluye una prueba que abre todas las pantallas con cada rol y pruebas del flujo
completo de caja, ventas, anulaciones, compras, mermas y ajustes.
