# Laravel Product Tag Manager

## 📌 Overview
This project is a Laravel 10 application that allows admins to:
- Manage Products (CRUD)
- Manage Rules (conditions + tags)
- Apply Rules to automatically tag products

This was built as part of the Laravel Practical Program task.

---

## 🚀 Features
- **Product Manager**
  - Add, Edit, Delete Products
  - Fields: Name, Description, Price, SKU, Quantity, Type, Vendor, Image, Tags
  - Product list with pagination
- **Rule Manager**
  - Add rules with multiple conditions (Type, SKU, Vendor, Price, Quantity)
  - Apply tags dynamically
  - Apply Rule button to update matching products
- **Extras**
  - AJAX forms with inline validation
  - SweetAlert2 notifications
  - Image upload & storage
  - JSON-based conditions & tags
- **Login Credentials**
  - Email:- admin@gmail.com
  - Password:- password
---

## ⚙️ Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/laravel-product-tag-manager.git
   cd laravel-product-tag-manager

2. Install dependencies:
    composer install
    npm install

3. Setup environment:
    cp .env.example .env
    php artisan key:generate

4. Configure database in .env file.

5. Run migrations and seeder:
    php artisan migrate
    php artisan db:seed

6. Link Storage
    php artisan storage:link

7. Start server:
    npm run dev
    php artisan serve