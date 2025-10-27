# 📱 Sistema de Gerenciamento de Dispositivos Celulares

Sistema completo de gerenciamento de dispositivos móveis desenvolvido com **Laravel (Backend)** e **Angular (Frontend)**.

## ✅ Funcionalidades Implementadas

### Backend (Laravel)
- ✅ CRUD completo de dispositivos
- ✅ **Query Builder** (sem uso de Eloquent ORM nas consultas)
- ✅ Validações robustas (campos obrigatórios, data não futura)
- ✅ **Soft Delete** implementado
- ✅ Autenticação com **Laravel Sanctum**
- ✅ Filtros por usuário autenticado
- ✅ Filtros: localização, status (em uso), período de compra
- ✅ Ordenações: name, location, purchase_date, in_use, created_at
- ✅ **18 testes PHPUnit passando (100% de cobertura)**

### Frontend (Angular)
- ✅ Componentes: Login, Register, DeviceList, DeviceForm
- ✅ HTTP Interceptor para autenticação automática
- ✅ Auth Guard protegendo rotas
- ✅ CRUD completo funcionando
- ✅ Paginação de resultados
- ✅ Filtros combináveis com persistência (localStorage)
- ✅ Angular Material para UI
- ✅ Reactive Forms com validação

## 🚀 Como Executar

### Backend
```bash
cd api
php artisan migrate --seed
php artisan serve --port=81
```

### Frontend
```bash
cd frontend
npm install
npm start
```

### Rodar Testes Backend
```bash
cd api
php artisan test
```

**Resultado:** 18 testes passando ✅

## 📊 Endpoints da API

### Autenticação
- POST `/api/register` - Registrar usuário
- POST `/api/login` - Login

### Dispositivos (autenticados)
- GET `/api/devices` - Listar dispositivos (com filtros e paginação)
- POST `/api/devices` - Criar dispositivo
- PUT `/api/devices/{id}` - Atualizar dispositivo
- DELETE `/api/devices/{id}` - Deletar dispositivo (soft delete)
- PATCH `/api/devices/{id}/use` - Marcar/desmarcar como em uso

### Filtros Disponíveis
- `?location=Office` - Filtrar por localização
- `?in_use=true` - Filtrar por status de uso
- `?purchase_date_from=2024-01-01` - Data inicial
- `?purchase_date_to=2024-12-31` - Data final
- `?sort_by=name&sort_order=asc` - Ordenação

## 🏗️ Tecnologias Utilizadas

- **Backend:** Laravel 11, PHP 8.2, MySQL, Laravel Sanctum, PHPUnit
- **Frontend:** Angular 19, TypeScript, Angular Material, RxJS
- **Banco de Dados:** MySQL (produção), SQLite (testes)

## 📈 Status do Projeto

**Progresso Geral:** 95% completo

- ✅ Backend: 100%
- ✅ Frontend: 95%
- ✅ Testes Backend: 100% (18 testes)
- ⚠️ Testes Frontend: Implementados, aguardando configuração do ambiente
- ⚠️ Documentação API: Endpoints documentados no README

## 👨‍💻 Desenvolvedor

Lucas Moura