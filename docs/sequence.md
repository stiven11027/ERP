# Secuencias críticas

## Venta POS

```mermaid
sequenceDiagram
  participant UI as React POS
  participant API as Laravel API
  participant DB as PostgreSQL
  UI->>API: POST /sales + Bearer + X-Company-Id
  API->>DB: Begin transaction
  API->>DB: Lock products for update
  API->>DB: Validate tenant and stock
  API->>DB: Insert sale/items + decrement stock
  API->>DB: Insert inventory movement and audit log
  DB-->>API: Commit
  API-->>UI: 201 sale JSON
```

Si una línea no tiene stock o falla una validación, la transacción se revierte y no queda venta parcial.
