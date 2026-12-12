# Casos de uso

```mermaid
flowchart LR
  Admin[Administrador empresarial] --> Auth[Autenticar usuario]
  Admin --> Tenant[Administrar empresa y usuarios]
  Vendedor[Vendedor / Cajero] --> Sale[Registrar venta]
  Sale --> Stock[Actualizar inventario]
  Inventario[Encargado de inventarios] --> Product[Gestionar productos]
  Contador[Contador] --> Dashboard[Consultar KPIs y reportes]
  Auditor[Auditor] --> Audit[Consultar auditoría]
```

Actores y permisos se implementan en roles y permisos de la API; cada operación se evalúa contra el tenant activo.
