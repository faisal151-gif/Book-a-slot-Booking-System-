# SlotBook

Appointment booking system with reminders. CSE391 project, Fall 2026.

Faisal Rahman (21201173)

Built with Laravel 12, PHP 8.2 and MySQL (XAMPP).

## Milestone 2

- User registration, login and logout (customers)
- Separate admin login
- Admin: manage services and time slots (add, edit, repeat over days, cancel)
- Customer: browse open slots, book with instant confirmation, view and cancel bookings

## Docs

- Milestone 1: feature list, UI design, ER diagram (`docs/milestone-1`)
- Milestone 2: updated ER diagram with a separate admins table (`docs/milestone-2`)

## Setup

Needs XAMPP (PHP 8.2+) and Composer. In `php.ini`, `extension=zip` should be enabled.

1. Start MySQL in XAMPP and create a database called `slotbook` in phpMyAdmin.
2. In the project folder:

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

3. Open http://127.0.0.1:8000

## Demo accounts

| Role | Email | Password |
|---|---|---|
| Customer | customer@slotbook.test | customer123 |
| Admin (/admin/login) | admin@slotbook.test | admin12345 |
