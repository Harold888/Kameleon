export interface Column<T> {
  key: keyof T & string
  label: string
  class?: string
}

export interface SelectOption {
  value: string
  label: string
}