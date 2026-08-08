# 🏨 Hotel Management System

A complete web-based **Hotel Management System** developed using Laravel and MySQL to manage hotel operations including customers, rooms, room types, bookings, check-in, check-out, billing, payments, and reports.

The system provides an organized and user-friendly interface for managing day-to-day hotel operations from a centralized application.

---

## 📌 Project Overview

The Hotel Management System is designed to simplify hotel management by providing a complete workflow from customer registration and room management to booking, check-in, check-out, invoicing, and payment processing.

The application helps hotel staff manage rooms and customers efficiently while maintaining booking and payment records.

---

## ✨ Features

### 👤 Customer Management
- Add new customers
- Update customer information
- Delete customers
- View customer records
- AJAX-based data loading and operations

### 🛏️ Room Type Management
- Add room types
- Edit room types
- Delete room types
- Manage room type information
- Manage room pricing

### 🏨 Room Management
- Add and manage hotel rooms
- Assign room types
- Manage room numbers
- Manage room status
- Upload room images
- Display available rooms
- Room availability management

### 📅 Booking Management
- Create new bookings
- Select customer
- Select available room
- Set check-in date
- Set check-out date
- Calculate booking amount
- Manage booking status
- Prevent unavailable rooms from being selected

### 🟢 Check-In Management
- View booking/customer information
- Process customer check-in
- Record actual check-in time
- Update booking status
- Update room availability/status

### 🔴 Check-Out Management
- Process customer check-out
- Record actual check-out time
- Update booking status
- Update room status
- Complete the guest stay process

### 🧾 Invoice & Billing
- Generate invoices
- Display booking and customer details
- Calculate total amounts
- Print invoices
- Maintain billing information

### 💳 Payment Management
- Record customer payments
- Manage payment information
- Payment reports
- Stripe card payment integration
- Stripe Checkout session handling

### 📊 Reports
- Booking reports
- Payment reports
- View and filter hotel records

### 🔐 Authentication
- User authentication
- Login
- Registration
- Password reset
- Email verification
- Password confirmation
- Profile management

---

## 🛠️ Technologies Used

### Backend
- PHP
- Laravel

### Frontend
- HTML5
- CSS3
- Bootstrap
- JavaScript
- jQuery
- AJAX
- Blade Templates

### Database
- MySQL

### Payment Gateway
- Stripe

### Development Tools
- Git
- GitHub
- Composer
- NPM
- Vite
- VS Code

---

## 🏗️ Application Modules

```text
Hotel Management System
│
├── Dashboard
│
├── Customer Management
│
├── Room Type Management
│
├── Room Management
│
├── Booking Management
│
├── Check-In
│
├── Check-Out
│
├── Billing
│   ├── Invoice
│   ├── Payment
│   └── Print Invoice
│
├── Reports
│   ├── Booking Report
│   └── Payment Report
│
└── Authentication
    ├── Login
    ├── Register
    ├── Password Reset
    └── Profile



Basic Work Flow of Booking🗄️ Database

The application uses MySQL as its database.

Main entities include:

Customers
Room Types
Rooms
Bookings
Payments
Users

Database relationships are used to connect customers, rooms, room types, bookings, and payment records.
Customer
   ↓
Room Selection
   ↓
Booking
   ↓
Check-In
   ↓
Guest Stay
   ↓
Check-Out
   ↓
Invoice
   ↓
Payment
   ↓
Booking Completed


⚙️ Installation

Follow the steps below to run the project locally.

1. Clone the Repository
git clone https://github.com/Amirraza12/hotel-management-system.git

Move into the project directory:

cd hotel-management-system

2. Install PHP Dependencies
composer install
3. Install Frontend Dependencies
npm install


4. Create Environment File

Copy the example environment file:

cp .env.example .env

For Windows:

copy .env.example .env
5. Generate Application Key
php artisan key:generate

🗄️ Database Configuration

Create a MySQL database.

Example:

hotel_management

Open the .env file and configure your database:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_management
DB_USERNAME=root
DB_PASSWORD=



🔨 Run Database Migrations

After configuring the database:

php artisan migrate

If seeders are available:

php artisan db:seed

Or:

php artisan migrate --seed

🖼️ Storage Configuration

The application uses Laravel storage for uploaded room images.

Create the storage symbolic link:

php artisan storage:link

This connects:

storage/app/public

with:

public/storage



▶️ Run the Application

Start the Laravel development server:

php artisan serve

The application will normally be available at:

http://127.0.0.1:8000

▶️ Run the Application

Start the Laravel development server:

php artisan serve

The application will normally be available at:

http://127.0.0.1:8000

💳 Stripe Configuration

Stripe is used for card payment processing.

Add your Stripe credentials to the .env file:

STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key

Never upload your real Stripe secret key to GitHub.

Use Stripe test credentials while developing and testing the application.

🔒 Environment & Security

Sensitive configuration should remain inside the .env file.

The following should not be uploaded to GitHub:

.env
/vendor
/node_modules

The repository should use .env.example to show the required environment variables without exposing private credentials.

📁 Project Structure
hotel-management-system/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── ...
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   ├── assets/
│   └── storage/
│
├── resources/
│   └── views/
│
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── console.php
│
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md

📸 Screenshots

Screenshots of the application can be added here.
<img width="1919" height="1079" alt="image" src="https://github.com/user-attachments/assets/e7aed04c-2d24-4e0a-9380-21946350bbbc" />
Customer Management
<img width="1890" height="1079" alt="image" src="https://github.com/user-attachments/assets/380cf520-2e4f-46c9-bc18-09499f3a3635" />
Room Management
<img width="1896" height="866" alt="image" src="https://github.com/user-attachments/assets/206ec371-b0ab-424b-b33a-9d423153319b" />
Booking Management
<img width="1919" height="1079" alt="image" src="https://github.com/user-attachments/assets/61c7b6a7-f40d-4963-85bc-44fcdc17762c" />
Check In/ Check-out screenshot is here
<img width="1903" height="886" alt="image" src="https://github.com/user-attachments/assets/33167213-bfea-4bed-9c5c-f63288983686" />
<img width="1919" height="1079" alt="image" src="https://github.com/user-attachments/assets/d185a001-43e0-487b-bb88-6da27fa7f735" />

Invoice & Payment
<img width="1903" height="884" alt="image" src="https://github.com/user-attachments/assets/ceefd540-2a28-4693-a7b6-b033c4f088be" />
<img width="1919" height="894" alt="image" src="https://github.com/user-attachments/assets/69db82e8-c81e-4fdc-a8ee-4c6029ba7cb0" />

🧪 Testing

Laravel's testing framework can be used to run the automated tests.

Run:

php artisan test

🚀 Future Improvements

Possible future improvements include:

Online room reservation
Email booking confirmations
SMS notifications
Advanced revenue reports
Role-based permissions
Multiple hotel/branch support
Customer booking history
Dashboard analytics
PDF invoice generation
REST API integration
Mobile-friendly improvements


🎯 Project Goals

The main goals of this project are:

Simplify hotel operations
Centralize customer and room information
Manage bookings efficiently
Track check-in and check-out
Manage invoices and payments
Provide useful hotel reports
Reduce manual record keeping
Provide a scalable Laravel-based architecture



👨‍💻 Developer

Amir Raza

PHP / Laravel Developer

Technologies:

PHP
Laravel
MySQL
HTML
CSS
Bootstrap
JavaScript
jQuery
AJAX
Git
GitHub
Stripe


📄 License
This project is developed for learning, portfolio, and demonstration purposes.
⭐ Support
If you find this project useful, consider giving the repository a ⭐ on GitHub.



