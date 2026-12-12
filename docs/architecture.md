# Arquitectura de Nexo ERP

## Contexto

Nexo es un SaaS multiempresa con un frontend React separado de una API Laravel. Cada request autenticado lleva un token Sanctum y un `X-Company-Id`; el middleware `EnsureCompanyAccess` verifica la pertenencia antes de exponer datos.

```mermaid
flowchart LR
  Browser[React + Vite] -->|Bearer token + X-Company-Id| API[Laravel REST API]
  API --> Auth[Sanctum]
  API --> Domain[Controllers / Requests / Services]
  Domain --> PG[(PostgreSQL)]
  Domain --> Redis[(Redis queues/cache)]
  Domain --> Audit[Audit logs]
```

## Reglas de aislamiento

- Las entidades operativas contienen `company_id` y tienen índices compuestos por empresa.
- El middleware rechaza empresas que no pertenecen al usuario con HTTP 403.
- Los controladores vuelven a comprobar el tenant en los recursos de ruta; un ID de otra empresa responde 404 para no revelar existencia.
- Las ventas usan transacciones y `lockForUpdate` para evitar sobreventa concurrente.
- Los cambios críticos escriben en `audit_logs`.

## Modelo de datos MVP

```mermaid
erDiagram
  USERS }o--o{ COMPANIES : membership
  COMPANIES ||--o{ PRODUCTS : owns
  COMPANIES ||--o{ CUSTOMERS : owns
  COMPANIES ||--o{ SUPPLIERS : owns
  COMPANIES ||--o{ SALES : owns
  SALES ||--|{ SALE_ITEMS : contains
  PRODUCTS ||--o{ SALE_ITEMS : sold
  PRODUCTS ||--o{ INVENTORY_MOVEMENTS : changes
  COMPANIES ||--o{ AUDIT_LOGS : records
```

## Próximos límites

El asistente empresarial usa un proveedor HTTP opcional (`AI_ENDPOINT`, `AI_API_KEY`, `AI_MODEL`) y cae a respuestas deterministas por tenant con tendencias, anomalías, baja rotación y sugerencias si no está configurado. Las ventas guardan `document_type=internal_receipt`, `legal_status=internal_only` y campos reservados para CUFE/estado DIAN; no se presentan como factura electrónica válida. El endpoint de comprobante genera un PDF descargable, el POS ofrece ticket HTML de 80 mm y muestra un QR identificador para documentos internos. Las copias se pueden listar, generar y restaurar con confirmación explícita. `DianGateway` solo envía una venta marcada explícitamente como `invoice` cuando `DIAN_ENABLED=true` y hay endpoint/API key; la integración debe validarse legal y técnicamente antes de producción.
