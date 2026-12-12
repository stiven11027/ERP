export type ApiSession = { token: string; companyId: number }

const baseUrl = (import.meta.env.VITE_API_URL || 'http://localhost:8000/api').replace(/\/$/, '')

async function request<T>(path: string, options: RequestInit = {}, session?: ApiSession): Promise<T> {
  const response = await fetch(`${baseUrl}${path}`, {
    ...options,
    headers: { Accept: 'application/json', 'Content-Type': 'application/json', ...(session ? { Authorization: `Bearer ${session.token}`, 'X-Company-Id': String(session.companyId) } : {}), ...(options.headers || {}) },
  })
  const payload = await response.json().catch(() => ({}))
  if (!response.ok) throw new Error(payload.message || payload.errors ? JSON.stringify(payload.errors || payload.message) : `API error ${response.status}`)
  return payload as T
}

export const api = {
  baseUrl,
  login: (email: string, password: string) => request<{ token?: string; company?: { id: number }; two_factor_required?: boolean; challenge?: string }>('/auth/login', { method: 'POST', body: JSON.stringify({ email, password }) }),
  verifyTwoFactor: (challenge: string, code: string) => request<{ token: string; company: { id: number } }>('/auth/2fa/verify', { method: 'POST', body: JSON.stringify({ challenge, code }) }),
  dashboard: (session: ApiSession) => request<{ data: Record<string, unknown> }>('/dashboard', {}, session),
  products: (session: ApiSession, search = '') => request<{ data: Array<{ id: number; name: string; sku: string; unit_price: number; stock: number; min_stock: number }> }>(`/products?search=${encodeURIComponent(search)}`, {}, session),
  createProduct: (session: ApiSession, product: Record<string, unknown>) => request('/products', { method: 'POST', body: JSON.stringify(product) }, session),
  list: async (session: ApiSession, resource: string) => { const payload = await request<{ data: Array<Record<string, unknown>> | { data?: Array<Record<string, unknown>> } }>(`/${resource}`, {}, session); return { data: Array.isArray(payload.data) ? payload.data : payload.data?.data || [] } },
  create: (session: ApiSession, resource: string, payload: Record<string, unknown>) => request(`/${resource}`, { method: 'POST', body: JSON.stringify(payload) }, session),
  uploadDocument: async (session: ApiSession, resource: string, payload: FormData) => { const response=await fetch(`${baseUrl}/${resource}`,{method:'POST',headers:{Accept:'application/json',Authorization:`Bearer ${session.token}`,'X-Company-Id':String(session.companyId)},body:payload}); const result=await response.json().catch(()=>({})); if(!response.ok) throw new Error(result.message||'No se pudo subir el documento'); return result },
  finance: (session: ApiSession, resource: string) => request<{ data: Array<Record<string, unknown>> | { data?: Array<Record<string, unknown>> } }>(`/finance/${resource}`, {}, session).then(payload => ({ data: Array.isArray(payload.data) ? payload.data : payload.data?.data || [] })),
  payReceivable: (session: ApiSession, id: number, amount: number) => request(`/finance/receivables/${id}/pay`, { method: 'POST', body: JSON.stringify({ amount }) }, session),
  payPayable: (session: ApiSession, id: number, amount: number) => request(`/finance/payables/${id}/pay`, { method: 'POST', body: JSON.stringify({ amount }) }, session),
  profitAndLoss: (session: ApiSession) => request<{ data: Record<string, number | Record<string, string>> }>('/finance/profit-and-loss', {}, session),
  adminUsers: (session: ApiSession) => api.list(session, 'admin/users'),
  adminRoles: (session: ApiSession) => api.list(session, 'admin/roles'),
  closeCash: (session: ApiSession, id: number, closingAmount: number) => request(`/cash/sessions/${id}/close`, { method: 'POST', body: JSON.stringify({ closing_amount: closingAmount }) }, session),
  reportSummary: (session: ApiSession) => request<{ data: { sales_total: number; sales_count: number; average_ticket: number; low_stock_products: number } }>('/reports/summary', {}, session),
  downloadSalesCsv: async (session: ApiSession) => { const response = await fetch(`${baseUrl}/reports/sales.csv`, { headers: { Accept: 'text/csv', Authorization: `Bearer ${session.token}`, 'X-Company-Id': String(session.companyId) } }); if (!response.ok) throw new Error('No se pudo exportar el reporte'); return response.blob() },
  downloadReportCsv: async (session: ApiSession, report: 'inventory'|'finance') => { const response = await fetch(`${baseUrl}/reports/${report}.csv`, { headers: { Accept: 'text/csv', Authorization: `Bearer ${session.token}`, 'X-Company-Id': String(session.companyId) } }); if (!response.ok) throw new Error('No se pudo exportar el reporte'); return response.blob() },
  downloadReceiptPdf: async (session: ApiSession, id: number) => { const response=await fetch(`${baseUrl}/sales/${id}/receipt.pdf`,{headers:{Accept:'application/pdf',Authorization:`Bearer ${session.token}`,'X-Company-Id':String(session.companyId)}}); if(!response.ok) throw new Error('No se pudo generar el comprobante'); return response.blob() },
  downloadThermalTicket: async (session: ApiSession, id: number) => { const response=await fetch(`${baseUrl}/sales/${id}/ticket`,{headers:{Accept:'text/html',Authorization:`Bearer ${session.token}`,'X-Company-Id':String(session.companyId)}}); if(!response.ok) throw new Error('No se pudo generar el ticket'); return response.text() },
  payrollSummary: (session: ApiSession) => request<{ data: { employees: number; paid: number; pending: number; payments: number } }>('/employees/payroll-summary', {}, session),
  settlePayroll: (session: ApiSession, period_start: string, period_end: string) => request('/employees/payroll-runs/settle', { method:'POST', body:JSON.stringify({period_start,period_end}) }, session),
  segmentCustomer: (session: ApiSession, id: number, segment: string) => request(`/customers/${id}/segment`, { method:'POST', body:JSON.stringify({segment}) }, session),
  addCustomerLoyalty: (session: ApiSession, id: number, points: number) => request(`/customers/${id}/loyalty`, { method:'POST', body:JSON.stringify({points}) }, session),
  company: (session: ApiSession) => request<{ data: Record<string, unknown> }>('/admin/company', {}, session),
  updateCompany: (session: ApiSession, payload: Record<string, unknown>) => request('/admin/company', { method:'PATCH', body:JSON.stringify(payload) }, session),
  importProducts: async (session: ApiSession, file: File) => { const form=new FormData(); form.append('file',file); const response=await fetch(`${baseUrl}/products/import`,{method:'POST',headers:{Accept:'application/json',Authorization:`Bearer ${session.token}`,'X-Company-Id':String(session.companyId)},body:form}); if(!response.ok) throw new Error('No se pudo importar el archivo'); return response.json() as Promise<{count:number}> },
}
