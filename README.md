# Library Management System

A Laravel 12 + Vue 3 + Inertia.js application for managing books, borrowings, and returns.

## Features

- CRUD operations for books
- Borrowing and returning books
- Fine calculation for overdue books
- Public API for books
- Responsive UI with Tailwind CSS

## Installation

1. Clone the repository
2. Run `composer install`
3. Run `npm install`
4. Run `php artisan migrate`
5. Run `php artisan db:seed`
6. Run `npm run build`
7. Run `php artisan serve`

## Usage

- Visit `/` for the landing page
- `/books` for book management
- `/borrowings` for borrowing management
- API endpoint: `/api/books` (GET)

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
