# Backend — test-back-laravel-8

Instrucciones mínimas para arrancar el proyecto en desarrollo (con Docker).

## Requisitos
- Docker y Docker Compose
- (Opcional) PHP y Composer si ejecutas en host

## Rápido inicio (Docker)

1. Copiar el archivo de entorno:

	 - Unix/macOS:
		 ```bash
		 cp .env.example .env
		 ```
	 - Windows PowerShell:
		 ```powershell
		 copy .env.example .env
		 ```

2. Levantar servicios (crear imágenes si es necesario):

```bash
docker compose up -d --build
```

3. Ejecutar comandos dentro del servicio `app`:

```bash
# Generar APP_KEY
docker compose exec app php artisan key:generate

# Crear enlace público para archivos subidos
docker compose exec app php artisan storage:link

# Migrar y seed (crea las tablas y datos iniciales)
docker compose exec app php artisan migrate --seed

# Limpiar caches (opcional)
docker compose exec app php artisan config:clear
docker compose exec app php artisan cache:clear
docker compose exec app php artisan view:clear

# Generar documentación OpenAPI (l5-swagger)
docker compose exec app php artisan l5-swagger:generate
```

4. Acceder a la aplicación / documentación

- API base: http://localhost:8000
- Swagger UI: http://localhost:8000/api/documentation
- Esquema JSON: http://localhost:8000/api-docs.json

Si `localhost:8000` no coincide con tu `docker-compose.yml`, ajusta el host/puerto.

## Ver imágenes subidas

Las imágenes se guardan en `storage/app/public/image_file/{product_id}/{filename}`.
Para servirlas públicamente la URL es:

```
http://localhost:8000/storage/image_file/{product_id}/{filename}
```

Asegúrate de haber ejecutado `php artisan storage:link` dentro del contenedor `app`.

## Notas útiles

- Si el contenedor MySQL indica incompatibilidades con datos existentes, puedes reiniciar volúmenes (ADVERTENCIA: destructivo):

```bash
docker compose down -v
docker compose up -d --build
```

- Para ejecutar comandos directos en el contenedor `app` (por ejemplo `php artisan migrate`), usa `docker compose exec app <comando>`.

## Ejecutar en el host (sin Docker)

1. Instalar dependencias:

```bash
composer install
npm install
npm run build
```

2. Copiar `.env`, generar `APP_KEY`, migrar y ejecutar:

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve --host=0.0.0.0 --port=8000
```

## Tests

Ejecutar tests PHP (si están configurados):

```bash
docker compose exec app ./vendor/bin/phpunit
```

---

Este README contiene los pasos esenciales para poner en marcha el backend en entorno de desarrollo. Si quieres, puedo añadir instrucciones específicas para Windows (WSL) o pasos de troubleshooting para errores frecuentes de Docker/MySQL.
