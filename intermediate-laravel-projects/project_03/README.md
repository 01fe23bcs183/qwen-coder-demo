# E-commerce Platform

## Description
A comprehensive e-commerce platform built with Laravel that enables businesses to sell products online. The system includes product management, shopping cart functionality, order processing, payment integration, and customer management capabilities.

## Features
- User authentication and role management
- Product catalog with categories and brands
- Shopping cart functionality
- Order management system
- Customer account management
- Product reviews and ratings
- Wishlist functionality
- Admin dashboard for managing products and orders
- Search and filtering capabilities

## Technologies Used
- Laravel 9.x
- PHP 8.0+
- MySQL/MariaDB
- Bootstrap (for frontend styling)

## Installation

1. Clone the repository:
```bash
git clone https://github.com/student/ecommerce-platform.git
```

2. Navigate to the project directory:
```bash
cd ecommerce-platform
```

3. Install dependencies:
```bash
composer install
```

4. Copy the environment file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Configure your database settings in the `.env` file

7. Run migrations:
```bash
php artisan migrate
```

8. Seed the database with initial data (optional):
```bash
php artisan db:seed
```

9. Start the development server:
```bash
php artisan serve
```

The application will be accessible at http://localhost:8000

## Database Schema
- users: id, name, email, password, phone, address, city, state, zip_code, country, role, created_at, updated_at
- categories: id, name, slug, description, parent_id, image, meta_title, meta_description, created_at, updated_at
- brands: id, name, slug, description, logo, website, contact_email, contact_phone, created_at, updated_at
- products: id, name, description, price, compare_price, sku, quantity, weight, status, category_id, brand_id, featured, created_at, updated_at
- product_images: id, product_id, image_path, alt_text, is_primary, created_at, updated_at
- reviews: id, user_id, product_id, rating, title, comment, verified_purchase, status, created_at, updated_at
- carts: id, user_id, product_id, quantity, session_id, created_at, updated_at
- wishlists: id, user_id, product_id, created_at, updated_at
- orders: id, user_id, order_number, status, payment_status, total_amount, shipping_address, billing_address, notes, created_at, updated_at
- order_items: id, order_id, product_id, quantity, unit_price, total_price, created_at, updated_at
- payments: id, order_id, amount, method, transaction_id, status, gateway_response, created_at, updated_at