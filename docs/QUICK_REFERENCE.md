# CleanSync Quick Reference

## Quick Start (copy-paste)
```bash
cd /home/azerty/dev/laravel/clean-sync
docker-compose up -d
docker-compose exec app composer install
docker-compose exec node npm install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
docker-compose exec node npm run build
```

Then visit `http://localhost`

## Demo Logins
```
owner@cleansync.local / password
cleaner1@cleansync.local / password
cleaner2@cleansync.local / password
admin@cleansync.local / password
```

## Essential Commands

### Docker
```bash
docker-compose up -d          # Start
docker-compose down           # Stop
docker-compose logs -f        # View logs
docker-compose ps             # Status
```

### Laravel
```bash
docker-compose exec app php artisan migrate           # Run migrations
docker-compose exec app php artisan migrate:fresh --seed # Reset DB
docker-compose exec app php artisan tinker            # Interactive shell
docker-compose exec app php artisan cache:clear       # Clear cache
```

### Database
```bash
docker-compose exec db mysql -u cleansync -ppassword cleansync
mysqldump -u cleansync -ppassword -h db cleansync > backup.sql
```

### Frontend
```bash
docker-compose exec node npm run dev      # Dev mode with hot reload
docker-compose exec node npm run build    # Production build
```

## Core Files

### Routes
- **API**: `routes/api.php` - All 30+ endpoints
- **Web**: `routes/web.php` - SPA catch-all

### Models (9 total)
```
app/Models/
├── User (with roles: owner/cleaner/admin)
├── SubscriptionPlan
├── OwnerProfile
├── CleanerProfile
├── Unit
├── CleaningRequest (with atomic assignment)
├── MessageThread
├── Message
└── AuditLog
```

### Controllers (8 total)
```
app/Http/Controllers/
├── Auth/AuthController (register, login, logout)
├── UnitController (CRUD)
├── CleaningRequestController (create, accept, complete)
├── MessageController (threads, messages)
├── SubscriptionController (plans, subscribe)
├── ReportController (totals, earnings)
├── OwnerController (dashboard)
└── CleanerController (dashboard)
```

### Vue Pages (7 components)
```
resources/js/pages/
├── Login.vue
├── Register.vue
├── Dashboard.vue
├── OwnerDashboard.vue
├── CleanerDashboard.vue
├── AdminDashboard.vue
└── NotFound.vue
```

### Migrations (9 files)
All in `database/migrations/` following pattern `000X_...` for ordering

## API Endpoints (Quick Reference)

### Auth
```
POST /api/auth/register
POST /api/auth/login
POST /api/auth/logout
GET  /api/auth/user
```

### Units
```
GET  /api/owners/{owner_id}/units
POST /api/owners/{owner_id}/units
PUT  /api/units/{unit_id}
DEL  /api/units/{unit_id}
```

### Requests
```
POST /api/owners/{owner_id}/requests
GET  /api/owners/{owner_id}/requests
GET  /api/requests/open (cleaners only)
GET  /api/requests/{request_id}
POST /api/requests/{request_id}/accept ⭐ (atomic)
POST /api/requests/{request_id}/decline
POST /api/requests/{request_id}/complete
POST /api/requests/{request_id}/verify
```

### Messaging
```
POST /api/threads
GET  /api/threads/{thread_id}/messages
POST /api/threads/{thread_id}/messages
```

### Subscriptions
```
GET  /api/plans
POST /api/users/{user_id}/subscribe
```

### Reports
```
GET /api/owners/{owner_id}/totals
GET /api/cleaners/{cleaner_id}/totals
```

## Key Implementation Details

### Atomic Assignment
```php
// In CleaningRequestController::accept()
DB::transaction(function () {
    $request = CleaningRequest::lockForUpdate()->find($id);
    if ($request->status !== 'open') throw error;
    $request->update(['status' => 'assigned', 'assigned_cleaner_id' => $user->id]);
    MessageThread::create([...]);
    AuditLog::create([...]);
});
```

### Subscription Check
```php
// In AuthController::login()
if (!$user->hasActiveSubscription()) {
    return response()->json(['message' => 'Subscription expired'], 403);
}
```

### Message Scoping
```php
// Only owner and assigned cleaner can view thread
if ($user->id != $thread->owner_id && $user->id != $thread->cleaner_id) {
    return 403;
}
```

## Testing
```bash
docker-compose exec app php artisan test
docker-compose exec app php artisan test --coverage
docker-compose exec app php artisan test tests/Feature/CleaningRequestTest.php
```

## Debugging Tips

### View SQL
```php
$query = Model::where(...);
dd($query->toSql(), $query->getBindings());
```

### Use Tinker
```bash
docker-compose exec app php artisan tinker
>>> User::with('subscriptionPlan')->first();
>>> exit
```

### Check Logs
```bash
docker-compose logs -f app | grep -i error
```

## Useful Endpoints for Testing

### Create Owner & Unit
```bash
curl -X POST http://localhost/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John",
    "email": "john@test.com",
    "password": "SecurePass123",
    "role": "owner",
    "company_name": "My LLC"
  }'
```

### Create Cleaning Request
```bash
curl -X POST http://localhost/api/owners/1/requests \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "unit_id": 1,
    "requested_start": "2024-11-20T10:00:00",
    "requested_end": "2024-11-20T13:00:00",
    "offered_amount": 100.00,
    "instructions": "Change linens"
  }'
```

## Database Schema Quick View

| Table | Purpose | Key Relationship |
|-------|---------|------------------|
| users | Core users (owner/cleaner/admin) | FK: subscription_plan_id |
| owner_profiles | Owner-specific data | 1:1 with users |
| cleaner_profiles | Cleaner-specific data | 1:1 with users |
| units | Properties | FK: owner_id |
| cleaning_requests | Jobs | FK: unit_id, owner_id, assigned_cleaner_id |
| message_threads | Conversations | 1:1 with cleaning_requests |
| messages | Chat messages | FK: thread_id, sender_user_id |
| subscription_plans | Plan tiers | Many:1 with users |
| audit_logs | Event history | Polymorphic |

## Status Codes

- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized (login required)
- `403` - Forbidden (not authorized)
- `404` - Not Found
- `409` - Conflict (e.g., request already accepted)
- `422` - Validation Failed
- `500` - Server Error

## File Locations

| What | Where |
|------|-------|
| Controllers | `app/Http/Controllers/` |
| Models | `app/Models/` |
| Migrations | `database/migrations/` |
| Seeders | `database/seeders/` |
| Vue Pages | `resources/js/pages/` |
| Vue Components | `resources/js/components/` |
| API Routes | `routes/api.php` |
| Web Routes | `routes/web.php` |
| Config | `bootstrap/app.php` |
| Docker Config | `docker-compose.yml`, `Dockerfile` |
| Docs | `docs/` |

## Development Workflow

1. **Make code changes**
2. **Check syntax**: `docker-compose exec app php artisan pint --test`
3. **Run tests**: `docker-compose exec app php artisan test`
4. **View logs**: `docker-compose logs -f app`
5. **Commit**: `git add . && git commit -m "message"`

## Common Issues

| Problem | Solution |
|---------|----------|
| Containers won't start | `docker-compose down -v` then `docker-compose up -d` |
| DB connection error | Check `.env` DB_HOST=db, wait for MySQL to be ready |
| Assets not loading | `docker-compose exec node npm run build` |
| Permission denied | `docker-compose exec app chown -R www-data:www-data storage` |
| Composer error | `docker-compose exec app composer clear-cache` |

## Key Constraints

✋ **Remember**:
- Atomic assignment uses `SELECT...FOR UPDATE` - don't remove!
- Messages are immutable - add check in update logic
- Subscriptions required for login (except admin)
- Only 1 message thread per cleaning request
- Only owner + assigned cleaner can access messages
- All timestamps must be UTC in database

## Performance Notes

- Queries use eager loading (`with()`)
- Indexes on frequently searched columns
- Composite index on (status, requested_start)
- Pagination on all list endpoints (default 15 per page)
- JSON fields for flexible data storage

## API Response Format

All responses follow:
```json
{
  "message": "Human readable message",
  "data": { "resource": "object" },
  "errors": { "field": ["Error message"] }
}
```

## Environment Variables Key Ones

```env
APP_ENV=local/production
APP_DEBUG=true/false
DB_HOST=db (Docker: 'db', Production: your-rds-host)
DB_DATABASE=cleansync
DB_USERNAME=cleansync
DB_PASSWORD=password
MAIL_HOST=mailhog (Dev), smtp.sendgrid.net (Prod)
```

---

**Last Updated**: November 17, 2024
**Status**: Ready for Development
**Next Milestone**: Implement detailed Vue pages (units list, request browsing, messaging UI)
