import { Routes } from '@angular/router';

// Components
import { LoginComponent } from './components/login/login';
import { RegisterComponent } from './components/register/register.component';
import { DeviceListComponent } from './components/device-list/device-list';
import { DeviceFormComponent } from './components/device-form/device-form.component';

// Guard
import { authGuard } from './guards/auth.guard';

export const routes: Routes = [
  { path: '', redirectTo: '/login', pathMatch: 'full' },
  { path: 'login', component: LoginComponent },
  { path: 'register', component: RegisterComponent },
  {
    path: 'devices',
    canActivate: [authGuard],
    children: [
      { path: '', component: DeviceListComponent },
      { path: 'new', component: DeviceFormComponent },
      { path: ':id/edit', component: DeviceFormComponent },
    ],
  },
  { path: '**', redirectTo: '/login' },
];