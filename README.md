# Laravel Project

This is a Laravel project.

## Prerequisites

- PHP >= 8.2
- Composer
- Node.js
- npm

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/user/repo.git
   ```
2. Install Composer dependencies:
   ```bash
   composer install
   ```
3. Create a copy of the `.env.example` file and name it `.env`:
   ```bash
   cp .env.example .env
   ```
4. Generate the application key:
   ```bash
   php artisan key:generate
   ```
5. Run the database migrations:
   ```bash
   php artisan migrate
   ```
6. Install npm dependencies:
   ```bash
   npm install
   ```
7. Build the frontend assets:
   ```bash
   npm run build
   ```

## Running the Application

To start the development server, run the following command:
```bash
php artisan serve
```

## Running Tests

To run the test suite, run the following command:
```bash
php artisan test
```
