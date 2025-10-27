import { Component, inject, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { Router, ActivatedRoute } from '@angular/router';
import { MatCardModule } from '@angular/material/card';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { MatButtonModule } from '@angular/material/button';
import { MatCheckboxModule } from '@angular/material/checkbox';
import { MatDatepickerModule } from '@angular/material/datepicker';
import { MatNativeDateModule } from '@angular/material/core';
import { MatProgressSpinnerModule } from '@angular/material/progress-spinner';
import { MatSnackBar, MatSnackBarModule } from '@angular/material/snack-bar';
import { DeviceService } from '../../services/device.service';

@Component({
  selector: 'app-device-form',
  standalone: true,
  imports: [
    CommonModule,
    ReactiveFormsModule,
    MatCardModule,
    MatFormFieldModule,
    MatInputModule,
    MatButtonModule,
    MatCheckboxModule,
    MatDatepickerModule,
    MatNativeDateModule,
    MatProgressSpinnerModule,
    MatSnackBarModule
  ],
  templateUrl: './device-form.component.html',
  styleUrl: './device-form.component.scss'
})
export class DeviceFormComponent implements OnInit {
  private fb = inject(FormBuilder);
  private deviceService = inject(DeviceService);
  private router = inject(Router);
  private route = inject(ActivatedRoute);
  private snackBar = inject(MatSnackBar);

  deviceForm: FormGroup;
  loading = false;
  isEditMode = false;
  deviceId?: number;
  maxDate = new Date();

  constructor() {
    this.deviceForm = this.fb.group({
      name: ['', [Validators.required, Validators.minLength(3)]],
      location: ['', [Validators.required]],
      purchase_date: ['', [Validators.required]],
      in_use: [false]
    });
  }

  ngOnInit(): void {
    this.deviceId = Number(this.route.snapshot.paramMap.get('id'));
    
    if (this.deviceId) {
      this.isEditMode = true;
      this.loadDevice();
    }
  }

  loadDevice(): void {
    this.loading = true;
    this.deviceService.getDevice(this.deviceId!).subscribe({
      next: (device) => {
        this.deviceForm.patchValue({
          name: device.name,
          location: device.location,
          purchase_date: new Date(device.purchase_date),
          in_use: device.in_use
        });
        this.loading = false;
      },
      error: (error) => {
        this.loading = false;
        this.snackBar.open('Erro ao carregar dispositivo', 'OK', { duration: 3000 });
        this.router.navigate(['/devices']);
      }
    });
  }

  onSubmit(): void {
    if (this.deviceForm.invalid) {
      return;
    }

    this.loading = true;
    const formData = {
      ...this.deviceForm.value,
      purchase_date: this.formatDate(this.deviceForm.value.purchase_date)
    };

    const request = this.isEditMode
      ? this.deviceService.updateDevice(this.deviceId!, formData)
      : this.deviceService.createDevice(formData);

    request.subscribe({
      next: () => {
        const message = this.isEditMode 
          ? 'Dispositivo atualizado com sucesso!' 
          : 'Dispositivo criado com sucesso!';
        this.snackBar.open(message, 'OK', { duration: 3000 });
        this.router.navigate(['/devices']);
      },
      error: (error) => {
        this.loading = false;
        const message = error.error?.message || 'Erro ao salvar dispositivo';
        this.snackBar.open(message, 'OK', { duration: 5000 });
      }
    });
  }

  formatDate(date: Date): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
  }

  cancel(): void {
    this.router.navigate(['/devices']);
  }
}