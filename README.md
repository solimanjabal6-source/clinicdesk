# ClinicDesk - Clinic Management System

A full-featured clinic dashboard supporting **Admin**, **Doctor**, and **Patient** roles.
Built with PHP 8+, MySQL, and AdminLTE 3.

---

## Features

| Role    | Capabilities |
|---------|-------------|
| Admin   | Manage doctors & patients, view all appointments, analytics dashboard, CSV export |
| Doctor  | View appointments, confirm/cancel, write prescriptions with optional PDF upload |
| Patient | Book appointments, view history, view & download prescriptions |

## Security
- PDO Prepared Statements (SQL Injection protection)
- CSRF token validation on all POST forms
- Role-based access control (RBAC)
- Session hardening (httpOnly, strict mode, regenerate on login)
- Secure file serving (prescriptions never publicly accessible)
- PHP execution blocked in uploads directory

---

## Requirements

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Apache with `mod_rewrite` enabled

---

## Installation

### 1. Copy files
```
cp -r clinicdesk/ /var/www/html/
```

### 2. Create database
```sql
mysql -u root -p < config/schema.sql
```

### 3. Configure database connection
Edit `config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'clinicdesk');
define('APP_URL',  'http://localhost/clinicdesk');
```

### 4. Set permissions
```bash
chmod 755 uploads/prescriptions/
chown -R www-data:www-data uploads/
```

### 5. Enable Apache mod_rewrite
```bash
a2enmod rewrite
service apache2 restart
```

---

## Default Login

| Role  | Email                    | Password  |
|-------|--------------------------|-----------|
| Admin | admin@clinicdesk.com     | Admin@123 |

> Change the default password immediately after first login.

---

## Folder Structure

```
clinicdesk/
├── config/
│   ├── config.php          # DB & app settings
│   └── schema.sql          # Database schema + seed data
├── core/
│   ├── Auth.php            # Session auth, CSRF, role checks
│   ├── Database.php        # PDO singleton
│   └── Model.php           # Base model with query helpers
├── models/
│   ├── UserModel.php
│   ├── DoctorModel.php
│   ├── AppointmentModel.php
│   └── PrescriptionModel.php
├── controllers/
│   ├── AuthController.php
│   ├── AppointmentController.php
│   └── PrescriptionController.php
├── views/
│   ├── shared/             # Layout (header, footer, sidebars, login, register)
│   ├── admin/              # Admin views
│   ├── doctor/             # Doctor views
│   └── patient/            # Patient views
├── admin/                  # Admin entry-point pages
├── doctor/                 # Doctor entry-point pages
├── patient/                # Patient entry-point pages
├── public/assets/          # CSS & JS
├── uploads/prescriptions/  # Secure upload directory
├── bootstrap.php           # Autoloader / dependency wirer
├── index.php               # Login entry point
├── register.php            # Patient self-registration
├── logout.php
└── .htaccess               # Security rules
```

---

## Appointment Workflow

```
Patient books → [pending]
     ↓
Doctor confirms → [confirmed]
     ↓
Doctor prescribes + completes → [completed]
     ↓
Patient views/downloads prescription
```

---

## CSV Export
Admin can export all appointments to CSV via the Appointments page or Reports page.

---

## License
MIT License - Free to use and modify.
