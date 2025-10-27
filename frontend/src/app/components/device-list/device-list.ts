import { Component, inject, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { Router } from '@angular/router';
import { FormBuilder, FormGroup, ReactiveFormsModule } from '@angular/forms';
import { MatCardModule } from '@angular/material/card';
import { MatButtonModule } from '@angular/material/button';
import { MatIconModule } from '@angular/material/icon';
import { MatTableModule } from '@angular/material/table';
import { MatPaginatorModule, PageEvent } from '@angular/material/paginator';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { MatSelectModule } from '@angular/material/select';
import { MatDatepickerModule } from '@angular/material/datepicker';
import { MatNativeDateModule } from '@angular/material/core';
import { MatProgressSpinnerModule } from '@angular/material/progress-spinner';
import { MatSnackBar, MatSnackBarModule } from '@angular/material/snack-bar';
import { MatTooltipModule } from '@angular/material/tooltip';
import { MatChipsModule } from '@angular/material/chips';
import { DeviceService } from '../../services/device.service';
import { AuthService } from '../../services/auth.service';
import { Device, DeviceFilters } from '../../models/device.model';

@Component({
  selector: 'app-device-list',
  standalone: true,
  imports: [
    CommonModule,
    ReactiveFormsModule,
    MatCardModule,
    MatButtonModule,
    MatIconModule,
    MatTableModule,
    MatPaginatorModule,
    MatFormFieldModule,
    MatInputModule,
    MatSelectModule,
    MatDatepickerModule,
    MatNativeDateModule,
    MatProgressSpinnerModule,
    MatSnackBarModule,
    MatTooltipModule,
    MatChipsModule
  ],
  templateUrl: './device-list.html',
  styleUrl: './device-list.scss'
})
export class DeviceListComponent implements OnInit {
  private deviceService = inject(DeviceService);
  private authService = inject(AuthService);
  private router = inject(Router);
  private snackBar = inject(MatSnackBar);
  private fb = inject(FormBuilder);

  devices: Device[] = [];
  loading = false;
  displayedColumns: string[] = ['name', 'location', 'purchase_date', 'in_use', 'actions'];
  
  // Paginação
  currentPage = 1;
  pageSize = 10;
  totalItems = 0;
  
  // Filtros
  filterForm: FormGroup;
  showFilters = false;

  constructor() {
    this.filterForm = this.fb.group({
      location: [''],
      in_use: [''],
      purchase_date_start: [''],
      purchase_date_end: [''],
      order_by: ['created_at'],
      order_direction: ['desc']
    });

    // Carregar filtros salvos do localStorage
    this.loadFiltersFromStorage();
  }

  ngOnInit(): void {
    this.loadDevices();
  }

  loadDevices(): void {
    this.loading = true;
    const filters = this.getFilters();
    
    this.deviceService.getDevices(this.currentPage, filters).subscribe({
      next: (response) => {
        this.devices = response.data;
        this.totalItems = response.total;
        this.currentPage = response.current_page;
        this.pageSize = response.per_page;
        this.loading = false;
      },
      error: (error) => {
        this.loading = false;
        this.snackBar.open('Erro ao carregar dispositivos', 'OK', { duration: 3000 });
      }
    });
  }

  getFilters(): DeviceFilters {
    const formValue = this.filterForm.value;
    const filters: DeviceFilters = {};

    if (formValue.location) filters.location = formValue.location;
    if (formValue.in_use !== '') filters.in_use = formValue.in_use === 'true';
    if (formValue.purchase_date_start) {
      filters.purchase_date_start = this.formatDate(formValue.purchase_date_start);
    }
    if (formValue.purchase_date_end) {
      filters.purchase_date_end = this.formatDate(formValue.purchase_date_end);
    }
    if (formValue.order_by) filters.order_by = formValue.order_by;
    if (formValue.order_direction) filters.order_direction = formValue.order_direction;

    return filters;
  }

  applyFilters(): void {
    this.currentPage = 1;
    this.saveFiltersToStorage();
    this.loadDevices();
  }

  clearFilters(): void {
    this.filterForm.reset({
      location: '',
      in_use: '',
      purchase_date_start: '',
      purchase_date_end: '',
      order_by: 'created_at',
      order_direction: 'desc'
    });
    localStorage.removeItem('device_filters');
    this.loadDevices();
  }

  saveFiltersToStorage(): void {
    localStorage.setItem('device_filters', JSON.stringify(this.filterForm.value));
  }

  loadFiltersFromStorage(): void {
    const savedFilters = localStorage.getItem('device_filters');
    if (savedFilters) {
      this.filterForm.patchValue(JSON.parse(savedFilters));
    }
  }

  onPageChange(event: PageEvent): void {
    this.currentPage = event.pageIndex + 1;
    this.pageSize = event.pageSize;
    this.loadDevices();
  }

  toggleUse(device: Device): void {
    this.deviceService.toggleUse(device.id).subscribe({
      next: (updatedDevice) => {
        const index = this.devices.findIndex(d => d.id === device.id);
        if (index !== -1) {
          this.devices[index] = updatedDevice;
        }
        const status = updatedDevice.in_use ? 'em uso' : 'disponível';
        this.snackBar.open(`Dispositivo marcado como ${status}`, 'OK', { duration: 3000 });
      },
      error: () => {
        this.snackBar.open('Erro ao atualizar dispositivo', 'OK', { duration: 3000 });
      }
    });
  }

  editDevice(id: number): void {
    this.router.navigate(['/devices', id, 'edit']);
  }

  deleteDevice(device: Device): void {
    if (confirm(`Deseja realmente excluir o dispositivo "${device.name}"?`)) {
      this.deviceService.deleteDevice(device.id).subscribe({
        next: () => {
          this.snackBar.open('Dispositivo excluído com sucesso', 'OK', { duration: 3000 });
          this.loadDevices();
        },
        error: () => {
          this.snackBar.open('Erro ao excluir dispositivo', 'OK', { duration: 3000 });
        }
      });
    }
  }

  addDevice(): void {
    this.router.navigate(['/devices', 'new']);
  }

  logout(): void {
    this.authService.logout().subscribe({
      next: () => {
        this.router.navigate(['/login']);
      }
    });
  }

  formatDate(date: Date): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
  }
}