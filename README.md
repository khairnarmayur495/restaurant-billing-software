# Restaurant Billing Software

Web-based restaurant billing application built with **Laravel 12**, **MySQL**, and **Blade**. Allows a cashier to manage menu items, create customer bills, and review previous transactions.

## Features

- **Login / Logout** — Cashier/Admin authentication using Laravel Breeze (auth-protected routes)
- **Menu Management** — Add, edit, list, and deactivate menu items (name, category, price, availability)
- **Billing / POS** — Select available items, update quantities, remove items, live bill calculation, optional customer name, dine-in/takeaway selection
- **Invoice** — Unique invoice number, date, item details, subtotal, discount, 5% tax, final total, printable invoice, payment mode (Cash/UPI/Card)
- **Bill History** — List saved bills with invoice number, date, amount, and payment mode; view and print existing bills

## Technology Used

- **PHP** 8.4
- **Laravel** 12.77
- **MySQL** (via XAMPP)
- **Blade** Templates
- **Tailwind CSS** (Breeze UI + CDN)
- **Chart.js** (Dashboard sales overview)

## Installation Steps

1. Clone or extract the project.
2. Install PHP dependencies:composer install
3. Install Node dependencies and build assets:npm install
                                              npm run build
4. Copy `.env.example` to `.env` and configure the database:DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_billing
DB_USERNAME=root
DB_PASSWORD=
5. Generate application key:php artisan key:generate
6. Run migrations and seeders (creates tables + sample menu data + demo user):php artisan migrate:fresh --seed
7. Start the development server:php artisan serve
8. Open `http://127.0.0.1:8000` in your browser.

## Demo Login Credentials

- **Email:** `admin@restaurant.test`
- **Password:** `password`

## Database

- **Migrations:** `database/migrations/`
- **SQL file:** `database/restaurant_billing.sql`
- **Seeder:** `database/seeders/MenuItemSeeder.php` + `DatabaseSeeder.php`

## Billing Rules

- Currency: **INR** (₹)
- Tax: fixed **5%** applied after discount
- Discount: flat amount, cannot exceed subtotal
- Quantity: positive whole numbers only
- All totals calculated and validated on the server, rounded to 2 decimal places
- Saved invoices retain original item names and prices (snapshot in `invoice_items` table)

## Sample Test

| Item | Qty | Unit Price | Amount |
|------|-----|-----------|--------|
| Veg Burger | 2 | 100.00 | 200.00 |
| Cold Coffee | 1 | 80.00 | 80.00 |
| **Subtotal** | | | **280.00** |
| Discount | | | 20.00 |
| Tax (5% of 260) | | | 13.00 |
| **Final Payable** | | | **273.00** |

## Screenshots

Add screenshots of the billing workflow in the `screenshots/` folder:

- Login page
- Dashboard
- Menu Management
- POS Billing (with sample items, discount, total)
- Printable Invoice
- Bill History

## Incomplete Features

None — all mandatory modules are implemented.

## Project Structure (Key Files)
app/
├── Http/Controllers/
│ ├── BillingController.php
│ ├── InvoiceController.php
│ ├── MenuController.php
│ └── ProfileController.php
├── Models/
│ ├── Invoice.php
│ ├── InvoiceItem.php
│ ├── MenuItem.php
│ └── User.php
database/
├── migrations/
├── seeders/
└── restaurant_billing.sql
resources/views/
├── billing/create.blade.php
├── dashboard.blade.php
├── invoices/index.blade.php
├── invoices/print.blade.php
├── layouts/
└── menu/
├── index.blade.php
├── create.blade.php
└── edit.blade.php
routes/web.php
## Screenshots

### Login Page
![Login](screenshots/login.png)

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Menu Management
![Menu Management](screenshots/menu.png)

### POS Billing
![POS Billing](screenshots/billing.png)

### Printable Invoice
![Invoice](screenshots/invoice.png)
---

*Internship Assessment — Restaurant Billing Software*