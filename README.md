# Paw Mart — Online Pet Shop

Paw Mart is an academic e-commerce web application developed as a senior Computer Science project at Lebanese International University. It was created by **Leia Kanaan** and **Fatima Zrek**, under the supervision of **Dr. Lama Darwish**.

The platform is designed to help customers browse pet supplies online and place orders. Guests can explore the shop, while registered customers can use shopping features. The project includes an administrative panel for managing catalog information and orders.

## Features:

### Customer-facing website
- Browse pet products and view product details.
- Search and filter products by category and pet species.
- Register and sign in to a customer account.
- Add products to a shopping cart and wishlist.
- Manage shipping information and place orders.
- View order history and invoices.
- Access the Max customer-support chatbot, which uses predefined questions and responses.

### Administration
- Filament-based administration panel.
- Manage products, categories, and species.
- View customer orders and update order statuses.

### Technology stack

- **Backend:** PHP, Laravel 9
- **Admin panel:** Filament 2
- **Frontend:** HTML, CSS, Bootstrap, JavaScript
- **Database:** MySQL
- **Local development (original environment):** XAMPP and phpMyAdmin

### Project context

This repository contains the source code for an academic project. The original implementation targeted local use in Lebanon and supported cash-on-delivery orders. The code has been preserved for portfolio and educational reference; it has not been freshly installed, tested, or deployed as part of this repository preparation.

### Project Documentation

The complete project documentation, including the system analysiss, design, implementation, and project details, is available here:

📄 [View / Download Paw Mart Documentation (PDF)](https://github.com/Leia7531/paw-mart/raw/refs/heads/main/docs/Documentation.pdf)

### Setup notes

The project was developed with PHP 8.0 and Laravel 9. The following is a general Laravel setup outline; exact environment requirements may vary depending on the original local configuration.

1. Install a compatible PHP version, Composer, Node.js/npm, and MySQL.
2. Clone this repository.
3. Install PHP dependencies with `composer install`.
4. Copy `.env.example` to `.env` and configure the local database and application settings.
5. Generate an application key with `php artisan key:generate`.
6. Create an empty MySQL database and configure its name and credentials in `.env`.
7. Review the project's migrations before running `php artisan migrate`.
8. Install frontend dependencies with `npm install`, then build assets with `npm run build`.
9. Start the local development server with `php artisan serve`.

**Important:** No production credentials, real customer records, or original database dump should be committed. The project may require additional configuration to run successfully.

### Contributors

- Leia Kanaan — Backend and Frontend development
- Fatima Zrek — Project collaborator

Academic project, Lebanese International University.
