export type ModuleKey = 'Resumen' | 'Ventas' | 'Inventario' | 'Clientes' | 'Proveedores' | 'Compras' | 'Oportunidades' | 'Finanzas' | 'Reportes' | 'Recursos humanos' | 'Administración' | 'Configuración'
export type Product = { id: number; name: string; sku: string; category: string; stock: number; minStock: number; price: number; status: 'En stock' | 'Bajo stock' }
export type Activity = { id: number; title: string; description: string; time: string; tone: 'blue' | 'green' | 'amber' }
