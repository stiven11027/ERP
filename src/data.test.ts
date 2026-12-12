import { describe, expect, it } from 'vitest'
import { products, salesData } from './data'

describe('Nexo ERP dashboard data', () => {
  it('flags products below their minimum stock', () => {
    expect(products.filter(product => product.stock <= product.minStock).map(product => product.sku)).toEqual(['HOG-014', 'HOG-032'])
  })

  it('contains a complete twelve-month financial series', () => {
    expect(salesData).toHaveLength(12)
    expect(salesData.every(point => point.ventas >= point.gastos)).toBe(true)
  })
})
