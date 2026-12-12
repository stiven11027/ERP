# Control de tareas

| Área | Estado | Evidencia |
|---|---|---|
| Inspección inicial | Completada | Workspace sin archivos previos |
| Arquitectura y estructura | Completada | `README.md`, `ROADMAP.md`, `src/` |
| Dashboard ejecutivo | Completada | KPIs, gráfico Recharts, actividad y alertas |
| Inventario MVP | Completada | Búsqueda, tabla, alta, exportación y localStorage |
| UI responsive | Completada | Breakpoints para tablet y móvil; modo claro/oscuro |
| Compilación y smoke test | Completada | `npm run build`; servidor local respondió HTTP 200 |
| Backend Laravel | Completada | Laravel 13, API REST, migraciones, seeders y Dockerfile |
| Auth Sanctum + rate limit | Completada | Registro, login, logout, tokens y limitadores |
| Multiempresa/RBAC | Completada | `company_id`, middleware, roles, permisos y test de aislamiento |
| Inventario/ventas | Completada | CRUD, importación/exportación CSV compatible con Excel, kardex, POS y venta atómica |
| Clientes/proveedores | Completada | CRUD API + tablas conectadas desde frontend |
| Catálogo/admin | Completada | Categorías, marcas, sucursales y roles por empresa |
| Compras/finanzas/CRM/RRHH | Completada | Compras, comparación de precios, cartera, CRM, finanzas y RR. HH. tienen API y flujos UI base |
| Reportes/asistente | Completada | Summary, CSV, PDF vía impresión y asistente configurable protegidos por tenant |
| Seguridad avanzada | Completada | TOTP 2FA con challenge UI, verificación de correo y recuperación de contraseña |
| Exportaciones | Completada | CSV descargable/importable de inventario, ventas, Excel-compatible y PDF mediante impresión |
| RBAC por endpoint | Completada | Middleware `permission:*` + permisos por rol |
| Pruebas automatizadas | Completada | 13 PHPUnit, 2 Vitest y 2 Playwright E2E verdes |
| CI/CD | Completada | GitHub Actions para build, unit tests y backend tests |
| Operación productiva | Completada | Health check, backups local/remoto, métricas, request IDs, worker/scheduler y Compose productivo |
| Integración DIAN preparada | Completada | Gateway configurable, estado, protección de comprobantes internos y campos CUFE |
| POS avanzado | En progreso | Apertura/cierre de caja, devoluciones, cotizaciones, PDF nativo, QR, pagos mixtos y ticket HTML 80 mm implementados; integración de driver térmico pendiente |
| Finanzas avanzadas | En progreso | CxC/CxP, presupuestos, cuentas bancarias, conciliación y estado de resultados API/UI implementados; conciliación automática y escenarios contables avanzados pendientes |
| CRM avanzado | En progreso | Historial de compras, segmentación y puntos de fidelización API; automatizaciones y embudo visual avanzado pendientes |
| RR. HH. avanzado | En progreso | Asistencia, solicitudes, horarios, documentos privados, salario base, pagos internos y liquidación idempotente; deducciones legales pendientes |
| Operaciones de inventario | En progreso | Traslados atómicos con existencias por sucursal; códigos QR/barra y lectura física pendientes |
| Administración empresarial | En progreso | Gestión API/UI de empresas, sucursales, usuarios, roles, permisos, moneda, impuestos, marca, notificaciones, copias y restauración protegida |
| IA empresarial | En progreso | Contexto por tenant, tendencias, baja rotación, anomalías y sugerencias deterministas; proveedor externo y evaluación avanzada pendientes |
| Documentación técnica | Completada | OpenAPI, arquitectura, ERD, requisitos, manuales y plan de pruebas |

## Criterio de cierre MVP

La interfaz debe compilar, permitir navegar entre módulos, crear un producto de prueba, conservarlo tras recargar, filtrar el catálogo y mostrar feedback de cada operación. La API debe sustituir los adaptadores locales antes de considerar listo el MVP empresarial.
