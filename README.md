# Estore - Laravel E-Commerce Application

## 1. Project Overview

Estore is a full-stack e-commerce web application built with Laravel 12, Blade, Tailwind CSS, Bootstrap, Alpine.js, AdminLTE, and Razorpay.

The project provides:

- Customer storefront
- Product browsing and filtering
- Shopping cart
- Address management
- Coupon discounts
- Checkout and payment processing
- Order and invoice management
- Administrative dashboard
- Product, category, brand, variant, coupon, user, transaction, and carousel management

## 2. Technology Stack

### Backend

- PHP 8.2+
- Laravel 12
- Laravel Breeze
- Eloquent ORM
- Razorpay PHP SDK
- PestPHP
- MySQL

### Frontend

- Blade templates
- Bootstrap
- Tailwind CSS
- Alpine.js
- Axios
- Vite
- jQuery
- AdminLTE
- SweetAlert2
- Owl Carousel

### Development Tools

- Composer
- npm
- Laravel Pint
- Laravel Pail
- Laravel Sail
- PHPUnit/Pest

## 3. Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   ├── AddressController.php
│   │   ├── BrandController.php
│   │   ├── CarouselImageController.php
│   │   ├── CartController.php
│   │   ├── CategoryController.php
│   │   ├── CouponController.php
│   │   ├── DashboardController.php
│   │   ├── OrderController.php
│   │   ├── PaymentMethodController.php
│   │   ├── ProductController.php
│   │   ├── ProductVariantController.php
│   │   ├── ProfileController.php
│   │   ├── StoreController.php
│   │   ├── TransactionController.php
│   │   ├── TransactionLogController.php
│   │   └── UserController.php
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Requests/
├── Models/
├── Providers/
└── View/Components/

database/
├── migrations/
├── factories/
└── seeders/

resources/
├── css/
├── js/
└── views/
    ├── admin/
    ├── auth/
    ├── components/
    ├── layouts/
    ├── profile/
    └── store/

routes/
├── web.php
├── auth.php
└── console.php

public/
├── images/
├── store/
├── css/
└── vendor/

tests/
├── Feature/
└── Unit/
