# Despliegue en Hostinger

Una sola app Laravel atiende tres dominios:

| Dominio | Qué sirve |
|---|---|
| `trucksideinsurance.com` (y `www`) | Sitio web |
| `admin.trucksideinsurance.com` | Administrador de contenido (CMS) del sitio web, por ahora un aviso |
| `cotizaciones.trucksideinsurance.com` | Plataforma de cotizaciones |

## Instalación actual

- **Carpeta del proyecto:** `/home/u236620409/domains/trucksideinsurance.com/public_html`
- El `.htaccess` de la raíz sirve solo `public/` y bloquea `.env`, `.git`, `vendor`, etc.
- **No hay despliegue automático:** subir a `main` no cambia el sitio. Se actualiza por SSH.
- **PHP:** el sitio y la terminal deben usar 8.4 o superior (lo exige `composer.json`).
  La terminal del servidor trae 8.3 por defecto: hay que usar `/opt/alt/php84/usr/bin/php`.

## Actualizar después de cada cambio

1. Subir los cambios a `main` en GitHub.
2. **Respaldar la base de datos** (hPanel → Bases de datos → phpMyAdmin → Exportar)
   si el cambio trae migraciones.
3. Entrar por SSH (los datos están en hPanel → Avanzado → Acceso SSH) y ejecutar:

```bash
alias php=/opt/alt/php84/usr/bin/php   # dura lo que dure la sesión
php -v                                 # debe decir 8.4
cd /home/u236620409/domains/trucksideinsurance.com/public_html
git status                             # si hay archivos modificados, detenerse y revisarlos
php artisan down
git pull origin main
php "$(which composer2)" install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
php artisan up
```

Si algún paso falla antes de `php artisan up`, el sitio queda en mantenimiento: corregir el error antes de reactivarlo.

Si el cambio trae variables nuevas (comparar con `.env.production.example`), agregarlas al `.env`
antes de `php artisan optimize`.

## Instalación desde cero

### 1. Requisitos en hPanel
- **Advanced → PHP Configuration:** PHP 8.4 o superior.
- **Databases → MySQL:** base `u236620409_truckside` y un usuario con todos los permisos.
- **Domains → Subdomains:** crear `admin` y `cotizaciones`, apuntando a la misma app que el dominio.
  Es lo que permite que Laravel decida por el host qué mostrar.
- Los subdominios necesitan un dominio real. Un dominio temporal de Hostinger
  (`*.hostingersite.com`) no permite subdominios propios.
- **Emails:** crear el buzón `info@trucksideinsurance.com` (invitaciones y recuperación de clave).

### 2. Código e instalación (por SSH)
Clonar `https://github.com/johbanC/Truckside.git` (rama `main`) en la carpeta del proyecto y, dentro de ella:

```bash
alias php=/opt/alt/php84/usr/bin/php
php "$(which composer2)" install --no-dev --optimize-autoloader
cp .env.production.example .env      # luego editar: DB_USERNAME, DB_PASSWORD, MAIL_PASSWORD
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

### 3. SSL
En hPanel → Security → SSL, activar el certificado para el dominio y cada subdominio.

### 4. Permisos
Confirmar que la cuenta principal tiene `role = admin` en la tabla `users`;
sin ese rol no aparece el menú de Usuarios.
