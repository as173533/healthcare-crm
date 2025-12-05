# Healthcare CRM System - Laravel 12

A complete healthcare CRM backend system with authentication, multi-role access, patient records, medical appointments, audit logs, and REST API using Sanctum — built as Senior Laravel Backend Assessment.

---

## Features

- Laravel Sanctum authentication (token-based)
- Roles & Permissions via Spatie (Admin, CRM Agent, Doctor, Patient, Lab Manager)
- Patient CRUD with Search (first_name, last_name, phone_number)
- Appointment Scheduling with doctor availability validation
- Patient Audit Trail (create/update/delete + IP + user tracking)
- Role-based Dashboards (Admin/CRM/Doctor/Patient/Lab)
- REST API for patients & appointments
- Seeder auto-creates test users for each role
- Azure deployment supported (production env config included)

---

##  Requirements

| Requirement | Version |
|---|---|
| PHP | 8.2+ |
| Composer | Latest |
| Laravel | 12 |
| DB | MySQL or PostgreSQL |
| Postman | for API testing |

---

##  Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Base URL  
http://127.0.0.1:8000  

API Base  
http://127.0.0.1:8000/api/

---

##  Test Accounts (Auto Seeded)

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| CRM Agent | crm@example.com | password |
| Doctor | doctor@example.com | password |
| Patient | patient@example.com | password |
| Lab Manager | lab@example.com | password |

---

## Authentication (Sanctum)

### Login → Get token
```
POST /api/login
{
  "email": "admin@example.com",
  "password": "password"
}
```

Use generated token for all secured API requests:
```
Authorization: Bearer <token>
Accept: application/json
```

---

## 📌 API Endpoints (Full List)

### Auth Routes
| Method | Route | Description |
|---|---|---|
| POST | /api/register | Create user |
| POST | /api/login | Generate token |
| GET | /api/user | Authenticated user |
| POST | /api/logout | Logout |

### Role Assignment (Admin Only)
| Method | Route | Body Example |
|---|---|---|
| POST | /api/users/{id}/roles | { "roles":["Doctor","CRM Agent"] } |

---

### Patient API

| Action | Method | Route |
|---|---|---|
| Create patient | POST | /api/patients |
| Get all patients | GET | /api/patients |
| Get one patient | GET | /api/patients/{patient_id} |
| Update | PUT/PATCH | /api/patients/{patient_id} |
| Delete | DELETE | /api/patients/{patient_id} |
| Audit logs | GET | /api/patients/{patient_id}/audits |

Search supported:
```
/api/patients?first_name=John
/api/patients?last_name=Doe
/api/patients?phone_number=9876
```

---

### Appointment API

| Action | Method | Route |
|---|---|---|
| Schedule | POST | /api/appointments |
| List All | GET | /api/appointments |
| View Details | GET | /api/appointments/{id} |
| Update Status/Reschedule | PUT/PATCH | /api/appointments/{id} |
| Cancel | DELETE | /api/appointments/{id} |
| Patient Appointments | GET | /api/appointments/patient/{id} |
| Doctor Appointments | GET | /api/appointments/doctor/{id} |

Doctor availability is auto validated — no double-booking allowed.

---



## Dashboards (Role Protected)

| Route | Role |
|---|---|
| /admin/dashboard | Admin |
| /crm/dashboard | CRM Agent |
| /doctor/dashboard | Doctor |
| /patient/dashboard | Patient |
| /lab/dashboard | Lab Manager |

Home preview  
http://127.0.0.1:8000/

---

## ☁ Azure Deployment Setup

### .env production config
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourapp.azurewebsites.net

DB_CONNECTION=sqlsrv
DB_HOST=<azure-host>
DB_PORT=1433
DB_DATABASE=<db-name>
DB_USERNAME=<db-user>
DB_PASSWORD=<db-pass>

QUEUE_CONNECTION=database
CACHE_DRIVER=redis
```

### After deploy run:
```bash
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
```

---

## Summary

This system is production-structured and includes:

✓ Tokens + RBAC  
✓ Patients + Appointments + Audit Logs  
✓ Full REST API  
✓ Azure deployable  
✓ Test accounts included  


