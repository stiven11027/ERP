# Despliegue

## Desarrollo

```bash
docker compose up -d postgres redis
cd backend
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

En otra terminal, desde la raíz, ejecuta `npm install && npm run dev`.

## Producción

- Usa secretos del proveedor para `APP_KEY`, credenciales de PostgreSQL y Redis.
- Cambia `APP_DEBUG=false`.
- Ejecuta `php artisan migrate --force`, `php artisan config:cache` y `php artisan route:cache`.
- Sirve `npm run build/dist` detrás de HTTPS y configura el origen permitido en CORS.
- Programa backups de PostgreSQL y monitorea las colas Redis.

La composición productiva está en `docker-compose.prod.yml`: incluye PostgreSQL persistente, Redis AOF, API Laravel, worker de colas, scheduler y frontend Nginx. Define `POSTGRES_DB`, `POSTGRES_USER`, `POSTGRES_PASSWORD` y un `backend/.env` de producción antes de ejecutar `docker compose -f docker-compose.prod.yml up -d --build`.

El comando `php artisan nexo:backup-database` genera archivos `.sql.gz` en `storage/app/backups` y elimina archivos antiguos según `BACKUP_RETENTION_DAYS`. El endpoint público `/api/health` comprueba la disponibilidad de la base de datos.

Para respaldo externo, define `BACKUP_REMOTE_URL` y `BACKUP_REMOTE_TOKEN`; el comando sube el archivo comprimido por HTTPS como multipart y falla si el destino remoto responde con error. El endpoint `/api/metrics` expone contadores Prometheus básicos y cada respuesta incluye `X-Request-Id`; los logs registran duración, estado, usuario y empresa.
