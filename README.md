# Nexo ERP

ERP SaaS multiempresa para PYMES colombianas. Incluye frontend React/Vite y backend Laravel API con PostgreSQL/Redis, autenticación Sanctum, aislamiento por empresa, auditoría, dashboard, inventario, clientes, proveedores y ventas atómicas.

## Inicio rápido

```bash
npm install
npm run dev
```

Para validar una compilación de producción:

```bash
npm run build
npm run preview
```

Backend:

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan test
php artisan serve
```

Producción: configura `backend/.env`, `POSTGRES_DB`, `POSTGRES_USER`, `POSTGRES_PASSWORD` y `APP_KEY`, y ejecuta `docker compose -f docker-compose.prod.yml up -d --build`. La composición incluye Nginx, API, worker, scheduler, PostgreSQL y Redis.

## Arquitectura prevista

```text
frontend/ (este MVP React + Vite)
backend/  Laravel REST API
database/ PostgreSQL migrations, seeders y ERD
infra/    Docker Compose, Redis, Nginx
docs/     API OpenAPI, ADR, manuales y diagramas
```

La interfaz separa tipos, datos, componentes y cliente HTTP en `src/api.ts`. La API se documenta en [`docs/openapi.yaml`](./docs/openapi.yaml). El almacenamiento local conserva datos de demostración para la vista sin sesión; las operaciones autenticadas usan el backend.

## Decisiones de producto

- Idioma: español; moneda: COP; zona horaria: `America/Bogota`.
- Los comprobantes mostrados son internos y no representan facturas electrónicas DIAN.
- El aislamiento multiempresa se implementará en backend con `tenant_id`, policies y pruebas de autorización.
- Las credenciales y secretos deben vivir únicamente en variables de entorno.
- Los backups se generan con `php artisan nexo:backup-database`; el health check está disponible en `/api/health`.

## Estructura actual

`src/App.tsx` contiene los flujos MVP, `src/data.ts` los datos iniciales reemplazables por API y `src/types.ts` los contratos de dominio. `src/styles.css` define el sistema visual Nexo y sus estados responsive.

## Próximo paso

Seguir [`ROADMAP.md`](./ROADMAP.md) y [`TASKS.md`](./TASKS.md) para ampliar POS, finanzas, RR. HH., reportes, IA y facturación electrónica DIAN.
