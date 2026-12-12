# Roadmap de Nexo ERP

## Fase 0 — Base de producto (completada)

- [x] Inspección de workspace y definición de arquitectura.
- [x] Aplicación React + TypeScript + Vite.
- [x] Sistema visual responsive con diseño premium.
- [x] Dashboard con KPIs, gráfico y actividad.
- [x] Inventario con búsqueda, alertas, exportación CSV y persistencia local.
- [x] Navegación de módulos y estados vacíos accionables.

## Fase 1 — Plataforma backend (completada)

- [x] Crear Laravel API y PostgreSQL con Docker Compose.
- [x] Migraciones de empresas, sucursales, usuarios, roles y permisos.
- [x] Sanctum, login, logout, rate limit, tokens, verificación de correo, recuperación y TOTP 2FA.
- [x] Middleware de tenant y auditoría.

## Fase 2 — MVP operativo (completada)

- [x] API de productos, categorías y movimientos atómicos.
- [x] Clientes, proveedores y ventas.
- [x] Métodos de pago, comprobantes internos y POS con carrito.
- [x] Cliente API en frontend y estados de carga/error.

## Fase 3 — Finanzas y operación avanzada (en progreso)

- [x] Compras, transacciones de caja y flujo de caja base.
- [x] Reportes imprimibles a PDF y CSV compatible con Excel.
- [x] Exportación CSV de inventario y ventas.
- [x] CRM base con oportunidades.
- [x] Recursos humanos base con empleados.

## Fase 4 — Inteligencia, calidad y despliegue

- [x] Asistente IA opcional con proveedor HTTP configurable, fallback seguro y consultas por tenant.
- [x] PHPUnit, Vitest, Playwright, pruebas de aislamiento y seguridad base.
- [x] OpenAPI, diagramas, CI/CD de GitHub Actions.
- [x] Compose productivo, health check, backups programados, worker y scheduler.
- [x] Observabilidad con métricas, request IDs, logs estructurados y backup remoto HTTP configurable.

## Fase 5 — Profundización funcional

- [~] POS avanzado: apertura/cierre de caja, devoluciones, cotizaciones, PDF nativo, QR y pagos mixtos implementados; impresión térmica pendiente.
- [~] Finanzas avanzadas: CxC/CxP, presupuestos, cuentas bancarias, conciliación y estado de resultados implementados; contabilidad avanzada pendiente.
- [~] CRM avanzado: historial, segmentación y fidelización por puntos implementados; automatización y embudo visual pendiente.
- [~] RR. HH. avanzado: asistencia, horarios, vacaciones, permisos, documentos y pagos internos; nómina completa pendiente.
