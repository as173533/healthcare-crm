# Healthcare CRM Backend — Laravel 12

A complete machine-test implementation for **Senior Laravel Backend Developer** role.

This system includes:

- Authentication (Sanctum Token Based)
- Role-Based Access Control (Spatie Permission)
- Patient CRUD + Search Filters
- Appointment Scheduling + Slot Availability Validation
- Full Patient Audit Logging (Create/Update/Delete)
- Postman Collection Included
- Azure Deployment Ready

---

## PROJECT FEATURES

| Feature | Status |
|---|:---:|
| Login + Register with Token | ✔ |
| Five Roles: Admin, CRM Agent, Doctor, Patient, Lab Manager | ✔ |
| Patient Management API | ✔ |
| Appointment Scheduler with Doctor Availability Check | ✔ |
| Audit Trail for Patients | ✔ |
| Postman Collection | ✔ |
| Azure Deployment Documentation | ✔ |

---

## 🧱 TECHNOLOGY STACK

| Component | Version |
|---|---|
| Laravel | 12 |
| Auth | Sanctum |
| RBAC | Spatie Laravel Permission |
| Database | MySQL |
| Runtime | PHP 8.2+ |

---

## INSTALLATION STEPS

```bash
git clone <your-repo-url>
cd healthcare-crm
composer install
cp .env.example .env
php artisan key:generate
