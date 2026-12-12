import { expect, test } from '@playwright/test'

test('navigates from dashboard to inventory', async ({ page }) => {
  await page.goto('/')
  await expect(page.getByRole('heading', { name: /Buenos días, Juan/i })).toBeVisible()
  await page.getByTitle('Inventario').click()
  await expect(page.getByRole('heading', { name: 'Inventario' })).toBeVisible()
  await expect(page.getByText('Catálogo de productos')).toBeVisible()
})

test('shows advanced finance and administration workspaces', async ({ page }) => {
  await page.goto('/')
  await page.getByRole('button', { name: 'Finanzas' }).click()
  await expect(page.getByRole('heading', { name: 'Finanzas', exact: true })).toBeVisible()
  await page.getByRole('button', { name: 'Administración' }).click()
  await expect(page.getByRole('heading', { name: 'Administración', exact: true })).toBeVisible()
})
