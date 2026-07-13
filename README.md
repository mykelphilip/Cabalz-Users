# Cabalz Users

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel" alt="Laravel Version">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php" alt="PHP Version">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

## Overview

**Cabalz Users** is a modern Laravel-based user management system designed to provide a robust, scalable foundation for handling user authentication, roles, and permissions. Built on Laravel 12 with contemporary development practices, this project leverages cutting-edge tools including Google 2FA, QR code generation, and Stripe integration for comprehensive user account management and payment processing.

Whether you're building a SaaS platform, a multi-tenant application, or an enterprise system, Cabalz Users provides the architectural groundwork to accelerate development while maintaining security and flexibility.

---

## Features

### Core Authentication & Security
- **Two-Factor Authentication (2FA)** via Google Authenticator with QR code generation
- **Secure Password Hashing** using bcrypt with configurable rounds
- **Session Management** with database persistence and encryption support
- **Role-Based Access Control** framework for scalable permission hierarchies

### User Management
- **Comprehensive User Model** with extensible attributes
- **Soft Deletes** for maintaining data integrity
- **User Activity Tracking** capabilities
- **Bulk Operations** support for enterprise deployments

### Payment Integration
- **Stripe Integration** for handling user subscriptions and payments
- **Transaction Logging** for audit trails
- **Webhook Support** for real-time payment updates

### Developer Experience
- **Laravel Breeze** for rapid UI scaffolding
- **Pest Testing Framework** for modern, readable test syntax
- **Laravel Tinker** REPL for interactive development
- **Vite Integration** with Tailwind CSS for modern frontend development
- **Laravel Pint** for automated code formatting

### Infrastructure
- **Database Migrations** for schema versioning and team collaboration
- **Seeders & Factories** for realistic test data generation
- **Queue System** with multiple driver support
- **Cache Layer** for performance optimization

---

## Requirements

| Component | Version |
|-----------|---------|
| PHP | 8.2 or higher |
| Laravel | 12.0+ |
| Composer | Latest stable |
| Node.js | 16+ (for frontend tooling) |
| npm | 7+ (for package management) |

### Optional Components
- **SQLite** (included, default database) or **MySQL 8.0+** / **PostgreSQL 12+**
- **Redis 6+** (for caching and queue drivers)
- **Stripe Account** (for payment processing)

---

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/mykelphilip/Cabalz-Users.git
cd Cabalz-Users
```

### 2. Quick Setup (Recommended)

The project includes an automated setup script that handles all configuration:

```bash
composer setup
```

This command performs the following operations sequentially:
- Installs PHP dependencies via Composer
- Creates `.env` configuration file from template
- Generates application encryption key
- Runs database migrations
- Installs Node.js dependencies
- Builds frontend assets with Vite

### 3. Manual Setup

If you prefer step-by-step installation:

```bash
# Install PHP dependencies
composer install

# Copy environment configuration
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database file
touch database/database.sqlite

# Run migrations
php artisan migrate

# Install Node.js dependencies
npm install

# Build frontend assets
npm run build
```

### 4. Environment Configuration

Edit `.env` and configure the following essential variables:

```env
APP_NAME=Cabalz
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=sqlite
# For MySQL: DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=cabalz_users
# DB_USERNAME=root
# DB_PASSWORD=

# Session & Cache Configuration
SESSION_DRIVER=database
CACHE_STORE=database

# Queue Configuration
QUEUE_CONNECTION=database

# Stripe Integration (optional)
STRIPE_PUBLIC_KEY=your_stripe_public_key
STRIPE_SECRET_KEY=your_stripe_secret_key

# Email Configuration (optional)
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@example.com
```

---

## Development

### Starting the Development Server

Run all development services concurrently (Laravel server, queue worker, and Vite asset compilation):

```bash
composer dev
```

This starts:
- **Laravel Server**: http://localhost:8000
- **Queue Listener**: Background job processing
- **Vite Dev Server**: Hot module reloading for frontend assets

### Running Tests

Execute the test suite with Pest:

```bash
composer test
```

For watching tests during development:

```bash
php artisan test --watch
```

### Database Management

#### Creating Migrations
```bash
php artisan make:migration create_users_table
```

#### Running Migrations
```bash
php artisan migrate
```

#### Rollback Migrations
```bash
php artisan migrate:rollback
```

#### Seeding the Database
```bash
php artisan db:seed
```

#### Interactive Development
Launch the Laravel Tinker REPL:

```bash
php artisan tinker
```

---

## Project Structure

```
Cabalz-Users/
├── app/                          # Application logic
│   ├── Http/                     # HTTP layer
│   │   ├── Controllers/          # Route controllers
│   │   └── Middleware/           # HTTP middleware
│   ├── Models/                   # Eloquent models
│   ├── Services/                 # Business logic
│   └── Providers/                # Service providers
├── config/                       # Configuration files
├── database/
│   ├── migrations/               # Schema migrations
│   ├── seeders/                  # Database seeders
│   └── factories/                # Model factories
├── resources/
│   ├── views/                    # Blade templates
│   ├── css/                      # Tailwind CSS
│   └── js/                       # JavaScript/Vue
├── routes/                       # Route definitions
│   ├── web.php                   # Web routes
│   └── api.php                   # API routes
├── storage/
│   ├── app/                      # Application files
│   └── logs/                     # Application logs
├── tests/                        # Test suites
│   ├── Feature/                  # Feature tests
│   └── Unit/                     # Unit tests
├── bootstrap/                    # Framework bootstrapping
├── public/                       # Web root
├── composer.json                 # PHP dependencies
├── package.json                  # Node.js dependencies
├── vite.config.js                # Vite configuration
├── phpunit.xml                   # PHPUnit configuration
└── .env.example                  # Environment template
```

---

## Key Dependencies

### Backend (Composer)

| Package | Purpose |
|---------|---------|
| `laravel/framework` | Core framework |
| `laravel/tinker` | Interactive REPL |
| `laravel/ui` | UI scaffolding |
| `pragmarx/google2fa` | Two-factor authentication |
| `simplesoftwareio/simple-qrcode` | QR code generation |
| `stripe/stripe-php` | Payment processing |

### Frontend (npm)

| Package | Purpose |
|---------|---------|
| `tailwindcss` | CSS framework |
| `laravel-vite-plugin` | Vite integration |
| `axios` | HTTP client |
| `vite` | Frontend build tool |

### Development

| Package | Purpose |
|---------|---------|
| `laravel/breeze` | Authentication scaffolding |
| `pestphp/pest` | Testing framework |
| `laravel/pint` | Code formatting |
| `fakerphp/faker` | Fake data generation |

---

## Configuration Guide

### Authentication

The project uses Laravel's built-in authentication with enhancement support for 2FA. Configure authentication behavior in `config/auth.php`:

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
],
```

### Two-Factor Authentication

Enable 2FA on the User model:

```php
// app/Models/User.php
use PragmaRX\Google2FA\Traits\Google2FA;

class User extends Model
{
    use Google2FA;
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'google2fa_secret',
    ];
}
```

### Payment Processing (Stripe)

Configure Stripe credentials in `.env`:

```env
STRIPE_PUBLIC_KEY=pk_test_...
STRIPE_SECRET_KEY=sk_test_...
```

Usage example:

```php
use Stripe\Stripe;
use Stripe\Customer;

Stripe::setApiKey(config('services.stripe.secret'));

$customer = Customer::create([
    'email' => $user->email,
    'name' => $user->name,
]);
```

### Database Drivers

#### SQLite (Default - Development)
Preconfigured and requires no additional setup. Ideal for single-developer projects.

#### MySQL
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cabalz_users
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### PostgreSQL
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=cabalz_users
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

---

## API Usage

### Authentication Endpoints

#### Register New User
```http
POST /register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "SecurePassword123!",
  "password_confirmation": "SecurePassword123!"
}
```

#### Login
```http
POST /login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "SecurePassword123!"
}
```

#### Logout
```http
POST /logout
Authorization: Bearer {token}
```

#### Two-Factor Authentication
```http
POST /2fa/setup
Authorization: Bearer {token}

{
  "password": "current_password"
}
```

---

## Testing

### Running the Test Suite

```bash
# Run all tests
composer test

# Run specific test file
php artisan test tests/Feature/AuthenticationTest.php

# Run tests with coverage report
php artisan test --coverage

# Watch mode for TDD
php artisan test --watch
```

### Writing Tests

Example test using Pest:

```php
// tests/Feature/AuthenticationTest.php
test('users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
});
```

---

## Deployment

### Production Checklist

- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Set `APP_ENV=production` in `.env`
- [ ] Generate a strong `APP_KEY` using `php artisan key:generate`
- [ ] Configure a robust database (MySQL or PostgreSQL)
- [ ] Set up Redis for caching and sessions in production
- [ ] Configure email service (SendGrid, AWS SES, etc.)
- [ ] Set up SSL/TLS certificates (HTTPS)
- [ ] Configure error monitoring (Sentry, Bugsnag)
- [ ] Implement database backups and retention policy
- [ ] Enable application logging and monitoring

### Environment Setup

```bash
# Production environment file
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:your_generated_key_here

# Production database
DB_CONNECTION=mysql
DB_HOST=production-db.example.com
DB_DATABASE=cabalz_users_prod
DB_USERNAME=app_user
DB_PASSWORD=strong_password

# Cache and session drivers
CACHE_STORE=redis
SESSION_DRIVER=cookie

# Queue processing
QUEUE_CONNECTION=redis
```

### Using Laravel Sail (Docker)

For containerized deployment:

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --force
```

---

## Performance Optimization

### Caching Strategy

```php
// Enable route caching
php artisan route:cache

// Enable config caching
php artisan config:cache

// Enable view compilation
php artisan view:cache
```

### Database Optimization

- Add indexes to frequently queried columns
- Use eager loading with `with()` to prevent N+1 queries
- Implement database query logging in development

```php
// Eager loading example
$users = User::with(['roles', 'permissions'])->get();
```

### Frontend Optimization

- Build assets for production: `npm run build`
- Enable gzip compression on your web server
- Use CDN for static assets
- Minify CSS and JavaScript (handled by Vite)

---

## Troubleshooting

### Common Issues

#### Application Key Not Set
```bash
php artisan key:generate
```

#### Database Connection Failed
- Verify database credentials in `.env`
- Ensure database server is running
- Check database user permissions

#### Migration Errors
```bash
# Rollback and re-run
php artisan migrate:rollback
php artisan migrate
```

#### Permission Denied on Storage Directory
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### Queue Jobs Not Processing
```bash
# Start the queue listener
php artisan queue:listen

# Or as a daemon
php artisan queue:work
```

### Debugging

Enable debug mode in `.env`:

```env
APP_DEBUG=true
```

View logs in `storage/logs/laravel.log`.

Use Laravel Debugbar:

```bash
composer require --dev barryvdh/laravel-debugbar
```

---

## Security Considerations

### Password Security
- Passwords are hashed using bcrypt (12 rounds by default)
- Configure `BCRYPT_ROUNDS` in `.env` for stronger hashing if needed

### Environment Variables
- Never commit `.env` file to version control
- Use `.env.example` as a template
- Rotate sensitive keys regularly in production

### CORS & CSRF Protection
- CSRF tokens are automatically included in all forms
- Configure CORS in `config/cors.php` for API access

### Session Security
```env
SESSION_ENCRYPT=true    # Encrypt session data
SESSION_DOMAIN=null     # Specify domain if needed
SESSION_PATH=/          # Specify path if needed
```

### Two-Factor Authentication
- Enforce 2FA for admin users
- Store backup recovery codes securely
- Log all 2FA changes for audit trails

---

## Contributing

We welcome contributions from the community! Please follow these guidelines:

1. **Fork the Repository**: Create a personal fork
2. **Create a Feature Branch**: `git checkout -b feature/amazing-feature`
3. **Make Your Changes**: Implement your feature or fix
4. **Write Tests**: Ensure new functionality is covered
5. **Run Tests**: `composer test`
6. **Format Code**: `php ./vendor/bin/pint`
7. **Commit Changes**: `git commit -m 'Add amazing feature'`
8. **Push to Branch**: `git push origin feature/amazing-feature`
9. **Open Pull Request**: Describe your changes and reference any related issues

### Code Style

This project adheres to [PSR-12](https://www.php-fig.org/psr/psr-12/) coding standards. Use Laravel Pint for automatic formatting:

```bash
php ./vendor/bin/pint
```

---

## Support & Documentation

- **Laravel Documentation**: https://laravel.com/docs
- **Laracasts Video Tutorials**: https://laracasts.com
- **GitHub Issues**: https://github.com/mykelphilip/Cabalz-Users/issues
- **Discussion Forum**: https://github.com/mykelphilip/Cabalz-Users/discussions

### Additional Resources

- [Google 2FA Documentation](https://github.com/antonioribeiro/google2fa)
- [Stripe PHP Library](https://github.com/stripe/stripe-php)
- [Laravel Best Practices](https://github.com/alexeymezenin/laravel-best-practices)

---

## Changelog

### Version 1.0.0 (Initial Release)
- ✨ Core user management system
- 🔐 Google 2FA integration
- 💳 Stripe payment processing
- 🎨 Tailwind CSS styling
- ✅ Comprehensive test suite
- 📝 Full documentation

For detailed version history, see [CHANGELOG.md](./CHANGELOG.md).

---

## License

The Cabalz Users project is open-source software licensed under the [MIT License](./LICENSE). You are free to use, modify, and distribute this software in accordance with the license terms.

---

## Author

**Mykel Philip**
- GitHub: [@mykelphilip](https://github.com/mykelphilip)
- Email: Contact via GitHub

---

## Acknowledgments

- Laravel framework and community
- All contributors and supporters
- Open-source packages and libraries used in this project

---

<p align="center">
  <strong>Happy coding! 🚀</strong>
</p>
