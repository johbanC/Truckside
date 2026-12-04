# Despliegue en Hostinger

Una sola app Laravel atiende tres dominios:

| Dominio | Qué sirve |
|---|---|
| `tudominio.com` (y `www`) | Sitio web |
| `admin.tudominio.com` | Administrador de contenido (CMS) del sitio web, por ahora un aviso |
| `cotizaciones.tudominio.com` | Plataforma de cotizaciones |

## 1. Requisitos en hPanel
- **Advanced → PHP Configuration:** PHP 8.3 o superior (Laravel 13 lo exige).
- **Databases → MySQL:** base `u236620409_truckside` y un usuario con todos los permisos.
- **Domains → Subdomains:** crear `admin` y `cotizaciones`.
- Los subdominios necesitan un dominio real. Un dominio temporal de Hostinger
  (`*.hostingersite.com`) no permite subdominios propios.

## 2. Subir el código
- **Websites → Git:** conectar `https://github.com/johbanC/Truckside.git`, rama `main`,
  y desplegar en una carpeta fuera de `public_html`, por ejemplo `/home/<usuario>/truckside`.
- Si no, por SSH: `git clone https://github.com/johbanC/Truckside.git truckside`

## 3. Apuntar los tres dominios a `public`
En hPanel, el dominio y cada subdominio deben tener como carpeta raíz (document root):

    /home/<usuario>/truckside/public

Los tres a la misma carpeta. Es lo que permite que Laravel decida por el host qué mostrar.

## 4. Instalar (por SSH, dentro de la carpeta del proyecto)
```bash
composer install --no-dev --optimize-autoloader
cp .env.production.example .env      # luego editar: dominio, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## 5. Actualizar después de cada cambio
```bash
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

## 6. SSL
En hPanel → Security → SSL, activar el certificado para el dominio y cada subdominio.
