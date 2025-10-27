export interface Device {
  id: number;
  name: string;
  location: string;
  purchase_date: string;
  in_use: boolean;
  user_id: number;
  created_at: string;
  updated_at: string;
  deleted_at?: string;
}

export interface DeviceResponse {
  data: Device[];
  current_page: number;
  per_page: number;
  total: number;
  last_page: number;
}

export interface DeviceFilters {
  location?: string;
  in_use?: boolean;
  purchase_date_start?: string;
  purchase_date_end?: string;
  order_by?: 'name' | 'location' | 'purchase_date' | 'in_use' | 'created_at';
  order_direction?: 'asc' | 'desc';
}