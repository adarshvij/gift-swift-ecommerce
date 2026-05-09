# Gift Swift - Full-Stack E-Commerce Platform

A full-stack Laravel e-commerce style gift store application where users can browse products, add items to cart, place orders, and track order history, while admins can manage products, users, and order statuses.

## Features

- User authentication (register, login, profile management) using Laravel Breeze.
- Product listing with category filtering and product detail pages.
- Cart management with quantity controls and stock validation.
- Order placement flow that converts cart items into orders and order items.
- Role-based access:
  - **Customer**: browse, add to cart, place and view personal orders.
  - **Admin**: manage products, update order statuses, and manage user admin roles.
- Seeded demo data for quick local testing.

## Backend Highlights

- Role-based authentication and authorization
- Middleware-protected admin routes
- Inventory and stock validation
- Relational database schema using Eloquent ORM
- Order and cart workflow management
- MVC-based Laravel application structure

## Tech Stack

- **Backend**: PHP 8.2+, Laravel 12
- **Frontend**: Blade, Vite, Tailwind CSS, Alpine.js
- **Database**: SQLite (default), supports other Laravel-compatible databases
- **Tooling**: Composer, NPM  

## Architecture Overview

The application follows Laravel's MVC architecture pattern:

- Models handle database interactions and relationships
- Controllers manage business logic and workflows
- Blade templates provide dynamic frontend rendering
- Middleware secures authenticated and admin-only routes
- SQLite is used for lightweight local development and testing

## Project Structure

```text
app/Http/Controllers   -> Application business logic
app/Models             -> Eloquent models
database/migrations    -> Database schema definitions
database/seeders       -> Demo and testing data
resources/views        -> Blade frontend templates
routes/web.php         -> Application routes

## Getting Started

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and NPM

### Installation

```bash
git clone <your-repository-url>
cd gift-app
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### Database Setup

The project uses SQLite by default.

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
```

### Run the Application

Option 1: run everything with one command:

```bash
composer run dev
```

Option 2: run backend and frontend separately:

```bash
php artisan serve
npm run dev
```

Then open: [http://localhost:8000](http://localhost:8000)

## Demo Accounts

After running `php artisan migrate --seed`:

- **Admin**
  - Email: `admin@example.com`
  - Password: `password`
- **Customer**
  - Email: `test@example.com`
  - Password: `password`

## Available Scripts

- `composer run dev` - Starts Laravel server, queue listener, logs, and Vite concurrently
- `composer run test` - Clears config cache and runs PHPUnit tests
- `npm run dev` - Starts Vite development server
- `npm run build` - Builds frontend assets for production

## Core Workflows

1. Browse products from the home/products page.
2. Filter products by category.
3. Add items to cart (authenticated customer accounts).
4. Place an order from the cart.
5. Review personal order history.
6. Admin users manage products, users, and order statuses.

## Security and Access Notes

- Cart actions are restricted for authenticated users.
- Admin routes are protected via `auth` + `admin` middleware.
- Stock is validated when adding to cart and before placing orders.

## Future Improvements

- Payment gateway integration
- Product search and sorting
- Order cancellation and returns
- Better admin analytics dashboard
- API layer for mobile integration

## License

This project is open-source and available under the [MIT License](https://opensource.org/licenses/MIT).
