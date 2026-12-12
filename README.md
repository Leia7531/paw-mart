🐾 Paw Mart — Online Pet Shop

Paw Mart is a full-stack e-commerce web application developed as a senior Computer Science project at Lebanese International University (LIU).

The platform provides an online shopping experience for pet owners, allowing customers to browse pet supplies, manage their shopping carts and wishlists, and place orders.

✨ Features

Customer Website

- Browse pet products and view product details.
- Search and filter products by category and pet species.
- Customer registration and authentication.
- Shopping cart and wishlist management.
- Manage shipping information and place orders.
- View order history and invoices.
- Interactive customer-support chatbot with predefined questions and responses.

Admin Dashboard

- Filament-powered administration panel.
- Manage products, categories, and pet species.
- View customer orders and manage order statuses.

🛠️ Technologies

Category| Technologies
Backend| PHP, Laravel 9
Frontend| HTML, CSS, Bootstrap, JavaScript
Admin Panel| Filament 2
Database| MySQL
Development Environment| XAMPP, phpMyAdmin

📄 Documentation

The complete project documentation covers the system analysis, requirements, design, implementation, and other project details.

📘 "View Project Documentation (PDF)" (docs/Documentation.pdf)

⚙️ Installation

Prerequisites

- PHP 8.0
- Composer
- Node.js and npm
- MySQL

Setup

1. Clone the repository:
   
   git clone https://github.com/Leia7531/paw-mart.git

2. Navigate to the project directory:
   
   cd paw-mart

3. Install PHP dependencies:
   
   composer install

4. Create your environment file:
   
   cp .env.example .env

5. Generate the application key:
   
   php artisan key:generate

6. Configure your MySQL database credentials in ".env" and create the database.

7. Review the existing migrations before running:
   
   php artisan migrate

8. Install frontend dependencies:
   
   npm install
npm run build

9. Start the Laravel development server:
   
   php artisan serve

Note: This repository preserves the original academic project source code. It has not been freshly installed or tested in the current repository environment, so additional configuration may be necessary.

👩‍💻 Contributors

- Leia Kanaan — Backend and Frontend Development
- Fatima Zrek — Project Collaborator

Senior Project — Lebanese International University (LIU)

Developed as part of the Bachelor of Science in Computer Science program.
- Leia Kanaan — Backend and Frontend development
- Fatima Zrek — Project collaborator

Academic project, Lebanese International University.
