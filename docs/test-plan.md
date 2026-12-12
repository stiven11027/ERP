# Plan de pruebas

| Nivel | Herramienta | Cobertura |
|---|---|---|
| Backend unit/feature | PHPUnit | Registro, API de productos, aislamiento y venta atómica |
| Frontend build | TypeScript + Vite | Tipos, compilación y bundle de producción |
| Frontend unit | Vitest | KPIs, stock mínimo y series financieras |
| E2E | Playwright | Dashboard → Inventario en Chromium; ampliar a login/POS |
| Seguridad | PHPUnit + revisión | 403/404 entre tenants, validación, rate limit y secretos |

Comandos actuales: `cd backend && php artisan test`; `npm run build`.
