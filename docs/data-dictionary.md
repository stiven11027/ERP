# Diccionario de datos MVP

| Tabla | Campos principales | Regla |
|---|---|---|
| companies | name, tax_id, currency, timezone | Tenant raíz; COP y America/Bogota por defecto |
| users | name, email, password | Credenciales; password nunca se serializa |
| company_user | company_id, user_id, is_owner | Membresía multiempresa |
| roles / permissions | slug, name | RBAC por empresa y operación |
| products | company_id, sku, prices, stock, min_stock | SKU único por empresa; precios decimal |
| customers | company_id, identification, type | Identificación única por empresa |
| suppliers | company_id, tax_id | NIT único por empresa |
| sales / sale_items | totals, payment_method, quantities | Venta y líneas; transacción atómica |
| sale_payments | sale_id, method, amount | Distribución de pagos para ventas mixtas |
| inventory_movements | type, quantity, reference | Kardex auditable |
| audit_logs | action, actor, metadata | Trazabilidad de cambios sensibles |
| accounts_receivable / accounts_payable | amount, paid_amount, due_date, status | CxC/CxP tenant-scoped, originadas desde ventas a crédito y órdenes de compra |
| employee_schedules | employee_id, weekday, starts_at, ends_at | Jornada semanal única por empleado |
| employee_documents | employee_id, type, name, path, expires_on | Documento laboral validado y almacenado en disco privado |
| budgets | category, amount, period_start, period_end | Presupuesto por categoría y periodo de la empresa |
| bank_accounts / bank_transactions | account, amount, reconciled | Cuenta bancaria y movimientos para conciliación |
| inventory_transfers / inventory_transfer_items | branches, product_id, quantity | Traslado atómico entre sucursales |
| branch_product_stocks | branch_id, product_id, quantity | Existencia por sucursal; el traslado conserva el stock total del producto |
| supplier_product_prices | supplier_id, product_id, unit_cost, validity | Comparación de precios vigente por proveedor y producto |
| employee_payments | employee_id, amount, payment_date, concept | Registro interno de pagos a colaboradores |
| employees.base_salary | base_salary | Base mensual usada por el resumen de nómina |
| payroll_runs / payroll_lines | period, employee_id, net_amount | Liquidación de nómina idempotente por periodo |
