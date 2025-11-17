# CleanSync Development Instructions

## Project Context
CleanSync is a local-first web platform connecting Airbnb owners with cleaning professionals. Built with:
- **Backend**: Laravel 12 with PHP 8.3
- **Frontend**: Vue.js 3 with Vite
- **Database**: MySQL 8.0
- **Containerization**: Docker & Docker Compose
- **Styling**: Tailwind CSS

## Key Architecture Points

### Authentication & Authorization
- Uses Laravel Sanctum for API token-based authentication
- Three user roles: `owner`, `cleaner`, `admin`
- Role-based middleware enforces access control
- CheckRole middleware validates user permissions

### Core Models & Relationships
1. **User** - Core user entity with role, subscription, and profile_meta
2. **OwnerProfile** & **CleanerProfile** - Role-specific extensions
3. **Unit** - Properties managed by owners
4. **CleaningRequest** - Jobs created by owners with atomic assignment
5. **MessageThread** & **Message** - In-app communication per request
6. **SubscriptionPlan** - Plan tiers with feature limits
7. **AuditLog** - Polymorphic audit trail

### Critical Business Logic
- **Atomic Assignment**: Uses `SELECT ... FOR UPDATE` to prevent race conditions on request acceptance
- **Message Threading**: One thread per cleaning request, scoped to owner/cleaner pair
- **Subscription Gating**: Users must have active subscription to login
- **Totals Tracking**: Per-cleaner totals for owners, per-owner totals for cleaners

## Development Workflow

### File Organization
```
clean-sync/
├── app/Models/          # Eloquent models
├── app/Http/
│   ├── Controllers/     # API controllers
│   └── Middleware/      # Custom middleware
├── database/
│   ├── migrations/      # DB schema
│   └── seeders/         # Demo data
├── resources/
│   ├── js/              # Vue components and pages
│   ├── css/             # Tailwind styles
│   └── views/           # Blade templates
├── routes/
│   ├── api.php          # API routes
│   └── web.php          # Web routes
├── docs/                # Documentation
└── docker/              # Docker config
```

### API Patterns
All API responses follow standard format:
```json
{
  "message": "Operation description",
  "data": { /* response data */ },
  "errors": { /* validation errors if applicable */ }
}
```

### Database Patterns
- Migrations use timestamps for ordering (0001_01_01_000000, etc.)
- All foreign keys use cascadeOnDelete or nullOnDelete
- Indexes applied to frequently queried columns
- Composite indexes for common WHERE + ORDER BY patterns

### Vue Component Patterns
- Components use Composition API (`setup()`)
- Axios for all API calls with error handling
- Tailwind CSS for all styling
- Router links for navigation within app

## Common Tasks

### Add New API Endpoint
1. Create migration if DB changes needed: `docker-compose exec app php artisan make:migration`
2. Create/update model in `app/Models/`
3. Create controller method in `app/Http/Controllers/`
4. Add route to `routes/api.php`
5. Create test in `tests/Feature/`
6. Document in `docs/API.md`

### Add Vue Component
1. Create `.vue` file in `resources/js/components/` or `resources/js/pages/`
2. Implement template, script, and scoped styles
3. Use Composition API with `ref()` and `computed()`
4. Import and register in appropriate page/parent component
5. Use Tailwind CSS classes for styling

### Database Operations
- Create migration: `docker-compose exec app php artisan make:migration create_table_name --create=table_name`
- Run migrations: `docker-compose exec app php artisan migrate`
- Fresh seed: `docker-compose exec app php artisan migrate:fresh --seed`
- Rollback: `docker-compose exec app php artisan migrate:rollback`

### Testing
- Feature tests in `tests/Feature/`
- Test file naming: `{Feature}Test.php`
- Run tests: `docker-compose exec app php artisan test`
- With coverage: `docker-compose exec app php artisan test --coverage`

## Important Constraints

### Atomic Assignment Rule
When implementing request acceptance:
- MUST use database transaction with row-level lock
- Query: `SELECT * FROM cleaning_requests WHERE id = ? FOR UPDATE`
- Check status is 'open' before updating
- Create message thread in same transaction
- Log audit event in same transaction

### Subscription Validation
- Users must have `subscription_expires_at` in future to login
- Admins exempt from subscription requirements
- Plans have `max_units` and `max_active_tasks` limits (enforce at creation time)

### Message Thread Safety
- Only owner and assigned cleaner can view/send messages
- Thread only created after request is assigned
- Messages are immutable (no update/delete)

## Code Standards

### PHP/Laravel
- PSR-12 coding standard (enforced by Pint)
- Controller methods return `response()->json()` format
- Always validate input with `$request->validate()`
- Use query scopes for common filters
- Type hints on all methods
- Relationships loaded via `with()` to prevent N+1

### Vue/JavaScript
- Use Composition API (not Options API)
- Use `ref()` for reactive state
- Use `computed()` for derived state
- Always include `key` on v-for loops
- Handle loading and error states
- Use `@submit.prevent` on forms

### Tailwind CSS
- Use utility-first approach
- Responsive classes: `sm:`, `md:`, `lg:`, `xl:`
- Dark mode aware when applicable
- Group related utilities logically

## Testing Priorities

### Must Test
1. Atomic assignment prevents race conditions
2. Role-based access control (owner/cleaner/admin)
3. Message thread scoping
4. Subscription validation
5. Totals calculation accuracy

### Should Test
1. API validation and error responses
2. Request filtering and pagination
3. Unit CRUD operations
4. Notification event emissions

## Debugging Tips

1. **View logs**: `docker-compose logs -f app`
2. **Database queries**: Use `toSql()` and `getBindings()` in tinker
3. **API calls**: Check browser DevTools Network tab
4. **Component issues**: Check Vue DevTools (if installed)
5. **Database state**: Connect directly: `docker-compose exec db mysql -u cleansync -ppassword cleansync`

## Documentation to Keep Updated

- `docs/API.md` - All endpoint changes
- `docs/DATABASE.md` - Schema changes
- `docs/SETUP.md` - New setup steps
- `README.md` - High-level overview

## Security Reminders

- Never log sensitive data (passwords, tokens, PII)
- Always validate and sanitize input
- Use prepared statements (Eloquent does this)
- Enforce CSRF on state-changing requests (done automatically)
- Check user authorization before operations
- Hash passwords (done automatically by User model)

## Performance Considerations

- Use index on frequently queried columns
- Load relationships eagerly with `with()`
- Paginate large result sets
- Use query scopes for reusable filters
- Avoid N+1 queries
- Cache static data (plans, roles)

## Deployment Notes

- Run migrations in production: `php artisan migrate --force`
- Set `APP_ENV=production` and `APP_DEBUG=false`
- Use real email service (not log driver)
- Enable HTTPS in production
- Regular backups of MySQL database
- Monitor logs and alerts
