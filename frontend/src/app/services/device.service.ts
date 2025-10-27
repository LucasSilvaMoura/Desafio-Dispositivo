import { Injectable, inject } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Device, DeviceResponse, DeviceFilters } from '../models/device.model';

@Injectable({
  providedIn: 'root'
})
export class DeviceService {
  private http = inject(HttpClient);
  private apiUrl = 'http://localhost:81/api/devices';

  getDevices(page: number = 1, filters?: DeviceFilters): Observable<DeviceResponse> {
    let params = new HttpParams().set('page', page.toString());

    if (filters) {
      if (filters.location) {
        params = params.set('location', filters.location);
      }
      if (filters.in_use !== undefined) {
        params = params.set('in_use', filters.in_use ? '1' : '0');
      }
      if (filters.purchase_date_start) {
        params = params.set('purchase_date_start', filters.purchase_date_start);
      }
      if (filters.purchase_date_end) {
        params = params.set('purchase_date_end', filters.purchase_date_end);
      }
      if (filters.order_by) {
        params = params.set('order_by', filters.order_by);
      }
      if (filters.order_direction) {
        params = params.set('order_direction', filters.order_direction);
      }
    }

    return this.http.get<DeviceResponse>(this.apiUrl, { params });
  }

  getDevice(id: number): Observable<Device> {
    return this.http.get<Device>(`${this.apiUrl}/${id}`);
  }

  createDevice(device: Partial<Device>): Observable<Device> {
    return this.http.post<Device>(this.apiUrl, device);
  }

  updateDevice(id: number, device: Partial<Device>): Observable<Device> {
    return this.http.put<Device>(`${this.apiUrl}/${id}`, device);
  }

  deleteDevice(id: number): Observable<void> {
    return this.http.delete<void>(`${this.apiUrl}/${id}`);
  }

  toggleUse(id: number): Observable<Device> {
    return this.http.patch<Device>(`${this.apiUrl}/${id}/use`, {});
  }
}