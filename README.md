# 🗓️ Booking Management System (Laravel 12)

A simple, production-ready **internal booking management system** built with **Laravel 12**, designed for **Admin and Staff operations**, with **read-only Client access**.

This project demonstrates clean architecture, role-based access control, and realistic booking workflows suitable for restaurants, salons, clinics, or service businesses.

---

## 🚀 Tech Stack

- Laravel 12  
- PHP 8.3  
- MySQL  
- AdminLTE (Admin UI)  
- Laratrust (Roles & Permissions)  

---

## 🎯 Project Scope (MVP)

### Core Features
- Services management  
- Staff management  
- Time slots & availability  
- Bookings management  
- Booking statuses:
  - `pending`
  - `confirmed`
  - `cancelled`
- Role-based authorization  
- Admin dashboard  

---

## 👥 Roles & Access

| Role   | Access |
|--------|--------|
| Admin  | Full system access |
| Staff  | Manage and confirm bookings |
| Client | View own bookings only (read-only) |

---

## 🧭 System Behavior

### Admin / Staff
- Login → **Dashboard**
- Can:
  - Manage services
  - Manage staff
  - Manage time slots
  - View all bookings
  - Confirm or cancel bookings

### Client
- Login → **My Bookings**
- No dashboard access
- Can:
  - View **only their own bookings**
- Cannot:
  - Create bookings
  - Confirm bookings
  - Cancel bookings
  - Access admin or staff pages

---

## 🔐 Demo Credentials

| Role   | Email             | Password |
|--------|-------------------|----------|
| Admin  | admin@demo.com    | password |
| Staff  | marc@demo.com     | password |
| Staff  | lina@demo.com     | password |
| Staff  | sarah@demo.com    | password |
| Client | clienta@demo.com  | password |
| Client | clientb@demo.com  | password |

---

## 📦 Installation

```bash
git clone <repository-url>
cd booking-system
composer install
cp .env.example .env
php artisan key:generate
```

---

## ⚙️ Environment Configuration

Edit the `.env` file and set the following values:

```env
APP_NAME="Booking Management System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=booking
DB_USERNAME=your username
DB_PASSWORD=your password
```

---

## 🗄️ Database Setup

Run migrations and seeders:

```bash
php artisan migrate
php artisan db:seed
```

### Seeded Data Includes
- Roles & permissions  
- Demo users (Admin, Staff, Clients)  
- Services  
- Staff members  
- Time slots  
- Sample bookings  

---

## 📁 Project Structure

```
app/
 ├── Models/
 ├── Http/
 │   ├── Controllers/
 │   └── Policies/
database/
 ├── migrations/
 └── seeders/
resources/
 ├── views/
routes/
 └── web.php
```

---

## 🔒 Authorization

- Role-based access control using Laratrust  
- Booking actions protected by policies  
- Clients are restricted to read-only access  
- Admin and Staff permissions enforced at route and policy level  
- Clients are redirected away from the dashboard  

---

## 🧪 Tested Scenarios

- Admin confirms and cancels bookings  
- Staff manages bookings  
- Client views only their own bookings  
- Unauthorized access returns **403**  
- Invalid booking state transitions are blocked  

---

## 🧠 Design Decisions

- Clients are read-only by design  
- Dashboards are limited to Admin and Staff  
- MVP-focused, no over-engineering  
- Clean separation between internal users and clients  

---

## 📌 Possible Use Cases

- Restaurant reservations  
- Salon or spa appointments  
- Clinic scheduling  
- Internal service bookings  

---

## 📄 License

This project is open-source and free to use for learning, demos, and interviews.

---

## 👤 Author

**Nourhan Mroueh**  
Senior Web Development Manager  
Laravel · PHP · MySQL · System Design  

---

## ✅ Project Status

**MVP Complete — Production-Ready Demo**
