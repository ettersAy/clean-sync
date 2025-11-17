# CleanSync - Airbnb Owner & Cleaner Connection Platform

A local-first web platform built with Laravel 12, Vue.js, MySQL, and Docker that connects Airbnb owners with cleaning professionals.

## Project Overview

CleanSync streamlines the process of managing cleaning requests and assignments between property owners and professional cleaners. The platform includes:

- **Subscription Management** - Plans for owners and cleaners with feature limits
- **Unit Management** - Owners can manage properties and units
- **Cleaning Requests** - Owners create requests, cleaners browse and accept
- **Task Assignment** - Atomic assignment with race condition prevention
- **In-App Messaging** - Direct communication between owners and cleaners
- **Money Tracking** - Track outstanding balances without payment processing
- **Role-Based Dashboards** - Separate interfaces for owners, cleaners, and admins

## Technology Stack

- **Backend**: Laravel 12 with PHP 8.3
- **Frontend**: Vue.js 3 with Vite
- **Database**: MySQL 8.0
- **Web Server**: Nginx
- **Containerization**: Docker & Docker Compose
- **Authentication**: Laravel Sanctum
- **Mail**: Mailhog (local development)

## Project Structure

```
clean-sync/
├── app/
│   ├── Models/              # Eloquent models
│   ├── Http/
│   │   ├── Controllers/     # API controllers
│   │   └── Middleware/      # Custom middleware
│   ├── Jobs/                # Queued jobs
│   ├── Events/              # Application events
│   └── Listeners/           # Event listeners
├── database/
│   ├── migrations/          # Database migrations
│   ├── seeders/             # Database seeders
│   └── factories/           # Model factories
├── routes/
│   ├── api.php              # API routes
│   └── web.php              # Web routes
├── resources/
│   ├── js/
│   │   ├── app.js           # Main Vue entry
│   │   ├── components/      # Vue components
│   │   └── pages/           # Page components
│   ├── css/                 # Stylesheets
│   └── views/               # Blade templates
├── docker/
│   ├── nginx/               # Nginx configuration
│   └── ssl/                 # SSL certificates (dev)
├── tests/                   # Test suites
├── .env.example             # Environment template
├── docker-compose.yml       # Docker services
└── Dockerfile               # PHP-FPM image
```

## Prerequisites

- Docker and Docker Compose
- Linux Mint 21.3 Cinnamon (or compatible Linux system)
- Git

## Quick Start

### 1. Clone or Navigate to Project

```bash
cd /home/azerty/dev/laravel/clean-sync
```

### 2. Set Up Environment

```bash
cp .env.example .env
```

### 3. Start Docker Services

```bash
docker-compose up -d
```

### 4. Install Dependencies

```bash
docker-compose exec app composer install
docker-compose exec node npm install
```

### 5. Generate Application Key

```bash
docker-compose exec app php artisan key:generate
```

### 6. Run Database Migrations

```bash
docker-compose exec app php artisan migrate
```

### 7. Seed Demo Data

```bash
docker-compose exec app php artisan db:seed
```

### 8. Access the Application

- **Application**: http://localhost
- **Mailhog**: http://localhost:8025 (email testing)

## Development Commands

```bash
# View logs
docker-compose logs -f app

# Run Artisan commands
docker-compose exec app php artisan <command>

# Run migrations
docker-compose exec app php artisan migrate

# Run seeders
docker-compose exec app php artisan db:seed

# Build frontend assets
docker-compose exec node npm run build

# Stop containers
docker-compose down
```

## API Documentation

Full API documentation is available in `docs/API.md`. Key endpoints include:

### Authentication
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user

### Owner APIs
- `GET /api/owners/{owner_id}/units` - List units
- `POST /api/owners/{owner_id}/units` - Create unit
- `POST /api/owners/{owner_id}/requests` - Create cleaning request

### Cleaner APIs
- `GET /api/requests/open` - Browse open requests
- `POST /api/requests/{request_id}/accept` - Accept request
- `POST /api/requests/{request_id}/decline` - Decline request

### Messaging
- `POST /api/threads` - Create message thread
- `GET /api/threads/{thread_id}/messages` - Get messages
- `POST /api/threads/{thread_id}/messages` - Send message

## Database Schema

See `docs/DATABASE.md` for detailed schema documentation.

## Testing

```bash
# Run test suite
docker-compose exec app php artisan test

# Run with coverage
docker-compose exec app php artisan test --coverage
```

## Deployment

For production deployment:

1. Update `.env` with production settings
2. Set `APP_ENV=production` and `APP_DEBUG=false`
3. Run migrations on production database
4. Use production-grade MySQL instance
5. Set up proper email service (SendGrid, AWS SES, etc.)
6. Enable HTTPS with valid SSL certificates

## Security Considerations

- Passwords are hashed with bcrypt (Argon2 optional)
- Sanctum tokens for API authentication
- Role-based middleware enforces access control
- Rate limiting on critical endpoints
- CSRF protection on all state-changing requests
- Input validation on all endpoints

## Contributing

1. Create feature branch: `git checkout -b feature/your-feature`
2. Commit changes: `git commit -am 'Add feature'`
3. Push to branch: `git push origin feature/your-feature`
4. Open pull request

## Support

For issues and questions, check the documentation in the `docs/` folder or review the implementation in relevant controllers and models.

## License

MIT License - see LICENSE file for details.
