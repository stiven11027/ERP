# Requisitos del sistema

## Funcionales MVP

- RF-01: registrar e iniciar sesión con tokens Sanctum.
- RF-02: asociar usuarios a una o más empresas y validar `X-Company-Id`.
- RF-03: crear, listar, buscar, actualizar y eliminar lógicamente productos.
- RF-04: registrar movimientos iniciales y de venta.
- RF-05: crear clientes y proveedores aislados por empresa.
- RF-06: registrar ventas con descuentos, impuestos, método de pago y actualización atómica de stock.
- RF-07: consultar KPIs del dashboard por empresa.
- RF-08: registrar auditoría de operaciones sensibles.

## No funcionales

- RNF-01: PostgreSQL como base de datos productiva y Redis para colas/cache.
- RNF-02: validación en Form Requests o validadores HTTP, respuesta JSON consistente y paginación.
- RNF-03: aislamiento multiempresa probado automáticamente.
- RNF-04: contraseñas hasheadas, secretos en entorno y endpoints protegidos.
- RNF-05: interfaz responsive, accesible y localizada para Colombia (COP / America-Bogota).
- RNF-06: compilación reproducible con CI para frontend y backend.
