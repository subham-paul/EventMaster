# 🎉 EventMaster - Event Management System

EventMaster is a modern web-based Event Management System developed using PHP and MySQL. The platform allows users to discover events, book services, make secure online payments, and download booking receipts. It also includes a powerful administrative dashboard for managing events, services, bookings, and users.

---

## 🚀 Features

### 👤 User Authentication & Authorization

* User Registration and Login
* Secure Password Management
* Session-Based Authentication
* Google OAuth 2.0 Login Integration
* Role-Based Access Control (User & Admin)

### 🎊 Event Management

* Browse Available Events and Services
* Featured Events Carousel
* Detailed Event Information
* Online Event Booking System

### 💳 Payment Integration

* Razorpay Payment Gateway Integration
* Secure Online Transactions
* Payment Success & Failure Handling
* Automated Booking Confirmation

### 📄 PDF Receipt Generation

* Generate Downloadable PDF Receipts
* Booking Summary Reports
* Dompdf Integration

### 📧 Email Notifications

* Contact Form Support
* Booking Confirmation Emails
* Transactional Email System
* PHPMailer Integration

### 🛠️ Admin Dashboard

* Admin Authentication
* Dashboard Analytics
* Service Management (CRUD Operations)
* User Management
* Booking Management

### 👨‍💼 User Dashboard

* Personal Dashboard
* Booking History
* Receipt Download
* Profile Management

### 📱 Responsive Design

* Mobile-Friendly Interface
* Modern UI/UX Design
* Cross-Browser Compatibility
* Interactive JavaScript Components

---

## 🏗️ Technology Stack

### Backend

* PHP 8+
* MySQL

### Frontend

* HTML5
* CSS3
* JavaScript
* Font Awesome
* Google Fonts

### Third-Party Libraries

* Dompdf
* PHPMailer
* Google API Client
* Razorpay API
* Composer

### Development Environment

* Laragon
* Nginx / Apache

---

## 📂 Project Structure

```bash
EventMaster/
│
├── admin/
│   ├── dashboard.php
│   ├── add-service.php
│   ├── edit-service.php
│   └── delete-service.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
│
├── config/
│   ├── db.php
│   └── env_loader.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── payment/
│   ├── razorpay.php
│   ├── success.php
│   └── cancel.php
│
├── user/
│   ├── dashboard.php
│   └── receipt.php
│
├── vendor/
│
├── index.php
├── about.php
├── services.php
├── book.php
├── contact.php
├── signup.php
├── login.php
├── logout.php
├── google-login.php
├── send-mail.php
├── composer.json
├── composer.lock
├── .htaccess
├── .gitignore
└── README.md
```

---

## 📦 Installation Guide

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/EventMaster.git
cd EventMaster
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Create Database

Create a MySQL database:

```sql
CREATE DATABASE eventmaster;
```

Import the provided SQL file into the database.

---

### 4. Configure Database

Update:

```php
config/db.php
```

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "eventmaster";
```

---

### 5. Configure Environment Variables

Create a `.env` file and add:

```env
GOOGLE_CLIENT_ID=your_client_id
GOOGLE_CLIENT_SECRET=your_client_secret
GOOGLE_REDIRECT_URI=http://localhost/EventMaster/google-login.php

RAZORPAY_KEY_ID=your_key
RAZORPAY_KEY_SECRET=your_secret

MAIL_HOST=smtp.gmail.com
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_PORT=587
```

---

### 6. Start Server

Using Laragon:

```bash
http://localhost/EventMaster
```

---

## 🔐 User Roles

### User

* Register/Login
* Browse Events
* Book Services
* Make Payments
* Download Receipts
* Manage Profile

### Admin

* Manage Services
* View Bookings
* Manage Users
* Monitor Payments
* Access Dashboard Analytics

---

## 📚 Composer Packages

Install required packages:

```bash
composer require dompdf/dompdf
composer require phpmailer/phpmailer
composer require google/apiclient
```

---

## 🔗 API Integrations

### Google OAuth 2.0

Used for secure social login authentication.

### Razorpay

Used for secure online payment processing.

### SMTP Email Service

Used for sending:

* Booking confirmations
* Contact form messages
* Notifications

---

## 📸 Screenshots

Add screenshots of:

* Home Page
* Event Listing
* Booking Page
* User Dashboard
* Admin Dashboard
* Payment Page
* PDF Receipt

Example:

```markdown
![Homepage](screenshots/homepage.png)
```

---

## 🔒 Security Features

* Password Hashing
* Session Protection
* Role-Based Access Control
* Input Validation
* SQL Injection Prevention
* XSS Protection
* Secure Payment Processing

---

## 🚀 Future Enhancements

* Event Categories
* Event Search & Filters
* Coupon & Discount System
* QR Code Ticket Generation
* SMS Notifications
* Multi-Vendor Support
* Event Reviews & Ratings
* Analytics Dashboard
* REST API Integration
* Progressive Web App (PWA)

---

## 🤝 Contributing

Contributions are welcome.

1. Fork the repository
2. Create a feature branch

```bash
git checkout -b feature-name
```

3. Commit changes

```bash
git commit -m "Added new feature"
```

4. Push to GitHub

```bash
git push origin feature-name
```

5. Create a Pull Request

---

## 📄 License

This project is licensed under the MIT License.

---

## 👨‍💻 Author

**Subham Paul**

GitHub: https://github.com/your-github-username

---

## ⭐ Support

If you find this project useful, please consider giving it a ⭐ on GitHub.
