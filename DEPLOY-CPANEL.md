# Despliegue en cPanel: una instalación por restaurante

Cada restaurante tiene **su propio subdominio, su propia carpeta, su propia base de datos y su propio `.env`**.
Así los datos de un restaurante nunca se mezclan con los de otro, y puedes cambiar el plan de cada uno por separado.

```
/home/TUUSUARIO/
├── public_html/                 ← tu web principal o landing (no tocar)
└── apps/
    ├── restaurante-1/           ← código Laravel completo
    │   └── public/              ← raíz del subdominio restaurante1.tudominio.com
    └── restaurante-2/
        └── public/              ← raíz del subdominio restaurante2.tudominio.com
```

> Importante: el código **nunca** va dentro de `public_html`. Solo la carpeta `public/` debe ser accesible desde internet.

---

## 1. Requisitos del hosting

- PHP **8.1 o superior** (en cPanel: *Select PHP Version* / *MultiPHP Manager*).
- Extensiones de PHP: `bcmath, ctype, fileinfo, gd, mbstring, openssl, pdo_mysql, tokenizer, xml, zip, intl`.
- MySQL 5.7+ o MariaDB 10.3+.
- Acceso a **Terminal** o SSH en cPanel (recomendado). Si no lo tienes, mira la sección 8.

## 2. Preparar el paquete (en tu PC)

```powershell
npm ci
npm run build
composer install --no-dev --optimize-autoloader
```

Comprime el proyecto **sin** estas carpetas y archivos: `node_modules`, `.git`, `.env`, `storage/logs/*`, `public/storage`.

## 3. Crear el subdominio y la base de datos

1. **Subdominios** → crea `restaurante1.tudominio.com` y como *Document Root* pon `apps/restaurante-1/public`.
2. **Bases de datos MySQL** → crea la base de datos `TUUSUARIO_rest1` y el usuario `TUUSUARIO_rest1` con una contraseña fuerte. Asígnale **todos los privilegios** sobre esa base.
3. **SSL/TLS Status** → ejecuta *AutoSSL* para el subdominio, para tener HTTPS gratis.

## 4. Subir el código

Con el **Administrador de archivos**, sube el `.zip` a `apps/restaurante-1/` y extráelo ahí.

## 5. Configurar `.env`

Copia `.env.production.example` como `.env` y completa:

- `APP_URL=https://restaurante1.tudominio.com`
- los datos de `DB_*`
- `APP_PLAN` (`basico`, `pro` o `premium`) y `APP_PLAN_VENCE` (fin del periodo pagado)
- `SOPORTE_WHATSAPP` y `SOPORTE_EMAIL` (aparecen cuando el plan no incluye un módulo o cuando la suscripción vence)
- `SANCTUM_STATEFUL_DOMAINS=restaurante1.tudominio.com`

Verifica que tenga `APP_ENV=production` y `APP_DEBUG=false`.

## 6. Comandos de instalación (Terminal de cPanel)

```bash
cd ~/apps/restaurante-1
php artisan key:generate --force
php artisan migrate --force
php artisan restaurante:instalar --email=admin@restaurante.com --nombre="Nombre del dueño"
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
chmod -R 775 storage bootstrap/cache
```

`restaurante:instalar` crea:
- los permisos;
- los roles por defecto: *Gerente General*, *Gerente de Ventas*, *Chef*, *Asistente de Cocina* y *Mesero*;
- el usuario administrador. Si no indicas contraseña, genera una segura y la muestra **una sola vez**.

> Si el comando `php` de la terminal no es la versión correcta, usa la ruta completa, por ejemplo `/opt/cpanel/ea-php82/root/usr/bin/php artisan ...`.

## 7. Verificar

- `https://restaurante1.tudominio.com` debe abrir la pantalla de login.
- `https://restaurante1.tudominio.com/.env` debe dar **403**.
- `https://restaurante1.tudominio.com/register` debe dar **404**.
- Entra con el administrador y completa los datos en **Configuración → Empresa**.

## 8. Si el hosting NO tiene Terminal

1. Ejecuta `composer install --no-dev` en tu PC y sube también la carpeta `vendor/`.
2. Crea la base de datos en tu PC con `php artisan migrate` y `php artisan restaurante:instalar`, expórtala con phpMyAdmin e impórtala en el phpMyAdmin del hosting.
3. Pon `APP_KEY` en el `.env` del servidor. Genera una clave nueva en tu PC con `php artisan key:generate --show`.
4. Crea el enlace de `storage`. Algunos hostings tienen la opción en el Administrador de archivos; si no, pídeselo a soporte.

## 9. Operación diaria del negocio

| Tarea | Cómo |
|---|---|
| **Cambiar de plan** a un cliente | Edita `APP_PLAN` en su `.env` y ejecuta `php artisan config:cache` |
| **Renovar** la suscripción | Cambia `APP_PLAN_VENCE` a la nueva fecha y ejecuta `php artisan config:cache` |
| **Suspender** por falta de pago | Pon una fecha pasada en `APP_PLAN_VENCE` (y `APP_PLAN_DIAS_GRACIA=0`). Los datos no se pierden |
| **Actualizar** el sistema | Sube los archivos nuevos (sin `.env` ni `storage`) y ejecuta `php artisan migrate --force` y los 3 `*:cache` |
| **Respaldos** | cPanel → *Copias de seguridad* → descarga la base de datos de cada restaurante **cada semana**. Configura respaldos automáticos si tu plan de hosting lo permite |

### Qué incluye cada plan (`config/planes.php`)

| Módulo | Básico | Pro | Premium |
|---|:-:|:-:|:-:|
| Mesas, pedidos, ventas, carta, clientes, reservaciones, configuración | ✅ | ✅ | ✅ |
| Compras e inventario (productos, ingresos) | — | ✅ | ✅ |
| Recetas / presupuesto por plato | — | ✅ | ✅ |
| Reportes con gráficos | — | ✅ | ✅ |
| API de reportes | — | ✅ | ✅ |
| Pedidos por QR + pantalla de cocina *(Fase 3)* | — | ✅ | ✅ |
| Usuarios | 3 | 8 | Ilimitados |

Para cambiar lo que incluye cada plan, edita `config/planes.php`.
