const dayMonth = new Intl.DateTimeFormat('es-CO', { day: 'numeric', month: 'short' })

export function parseLocalDate(value: string): Date {
  const [year, month, day] = value.split('-').map(Number)
  return new Date(year ?? 0, (month ?? 1) - 1, day ?? 1)
}

export function formatDueDate(value: string | null): string {
  return value === null ? 'Sin fecha' : dayMonth.format(parseLocalDate(value))
}