# Healthcare Patient Appointment Booking System

Core PHP + MySQL application with three roles: **Patient**, **Admin**, and **Doctor**.

## Requirements

- PHP 7.4+ (with PDO, session, json)
- MySQL 5.7+ / MariaDB
- Apache with mod_rewrite (or equivalent)

## Setup

1. **Database**
  - **New install:** Run `database/schema.sql` in phpMyAdmin (or MySQL client) to create the database, tables (users, patients, doctors, appointments, specializations), and seed data.
  - **Upgrading from an existing install:** After pulling the latest code, run `database/migrations/001_add_specializations.sql` once to add the `specializations` table and the `specialization_id` column to `doctors`. If the column already exists, comment out or skip the two `ALTER TABLE` lines at the end of that file.
2. **Configuration**
  - Edit `config/database.php` if needed (host, database name, user, password).
  - Edit `config/app.php` and set `base_url` to match your URL (e.g. `/PatientBookingPlatform/public`).
3. **Web server**
  - Point the document root to the `public` folder, or ensure the project is under a virtual host and `public` is the entry.
  - Ensure `.htaccess` is allowed (AllowOverride All for the `public` directory).

## Default login

- **Admin:** email `admin@example.com`, password `password` (change in production).

Patients register via the site. Doctors are created by Admin (Doctors → Add doctor).

## Usage

- **Patients:** Register, log in, book appointments (choose doctor, date, time slot), view and cancel appointments.
- **Admin:** Log in, manage doctors (add/edit/deactivate), view and filter appointments, change appointment status.
- **Doctors:** Log in with credentials created by Admin; view “My appointments” for the next 7 days.

## Project structure

- `config/` – app and database config
- `core/` – Router, Database, Controller, helpers
- `public/` – entry point (`index.php`), assets, `.htaccess`
- `app/controllers/` – Auth, Patient, Admin, Doctor, Appointment
- `app/models/` – User, Patient, Doctor, Appointment
- `app/views/` – layouts and role-specific views
- `database/` – schema and migrations folder
- `storage/logs/` – logs

