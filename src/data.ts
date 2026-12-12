import type { Activity, Product } from './types'

export const products: Product[] = [
  { id: 1, name: 'Café orgánico Sierra', sku: 'CAF-001', category: 'Alimentos', stock: 248, minStock: 50, price: 28500, status: 'En stock' },
  { id: 2, name: 'Set de tazas Nexo', sku: 'HOG-014', category: 'Hogar', stock: 18, minStock: 25, price: 79000, status: 'Bajo stock' },
  { id: 3, name: 'Cuaderno ejecutivo A5', sku: 'PAP-203', category: 'Papelería', stock: 96, minStock: 30, price: 32000, status: 'En stock' },
  { id: 4, name: 'Audífonos Studio Pro', sku: 'TEC-088', category: 'Tecnología', stock: 42, minStock: 15, price: 249000, status: 'En stock' },
  { id: 5, name: 'Lámpara de escritorio', sku: 'HOG-032', category: 'Hogar', stock: 9, minStock: 20, price: 118000, status: 'Bajo stock' },
]

export const activities: Activity[] = [
  { id: 1, title: 'Nueva venta registrada', description: 'Venta #NV-1048 · $1.248.000', time: 'Hace 8 min', tone: 'green' },
  { id: 2, title: 'Stock bajo', description: 'Set de tazas Nexo · 18 unidades', time: 'Hace 32 min', tone: 'amber' },
  { id: 3, title: 'Nuevo cliente creado', description: 'Constructora Arca S.A.S.', time: 'Hace 1 h', tone: 'blue' },
  { id: 4, title: 'Compra recibida', description: 'Orden #OC-221 · 46 productos', time: 'Hace 2 h', tone: 'blue' },
]

export const salesData = [
  { month: 'Ene', ventas: 28, gastos: 18 }, { month: 'Feb', ventas: 34, gastos: 21 }, { month: 'Mar', ventas: 31, gastos: 20 },
  { month: 'Abr', ventas: 42, gastos: 25 }, { month: 'May', ventas: 39, gastos: 24 }, { month: 'Jun', ventas: 51, gastos: 28 },
  { month: 'Jul', ventas: 48, gastos: 26 }, { month: 'Ago', ventas: 58, gastos: 31 }, { month: 'Sep', ventas: 54, gastos: 30 },
  { month: 'Oct', ventas: 63, gastos: 33 }, { month: 'Nov', ventas: 61, gastos: 32 }, { month: 'Dic', ventas: 69, gastos: 36 },
]
