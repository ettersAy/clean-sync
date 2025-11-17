# CleanSync Development Guide

## Overview
This guide covers local development setup, testing, and deployment procedures for the CleanSync platform.

---

## System Requirements

### Development Environment
- **OS**: Linux Mint 21.3 Cinnamon (or compatible Linux)
- **Docker**: 20.10+ with Docker Compose
- **Git**: 2.30+
- **Memory**: Minimum 4GB RAM (8GB recommended)
- **Disk**: 10GB free space

### Container Specifications
- **PHP**: 8.3-fpm
- **MySQL**: 8.0
- **Node.js**: 20-alpine
- **Nginx**: Latest Alpine
- **Mailhog**: For local email testing

---

## Initial Setup

### 1. Clone Repository
```bash
cd /home/azerty/dev/laravel/clean-sync
git init
git add .
git commit -m "Initial commit: CleanSync project scaffold"
```

### 2. Environment Configuration
```bash
cp .env.example .env
```

Update `.env` if using different Docker network or database credentials:
```env
DB_HOST=db
DB_PORT=3306
DB_DATABASE=cleansync
DB_USERNAME=cleansync
DB_PASSWORD=password
MAIL_HOST=mailhog
MAIL_PORT=1025
```

### 3. Build and Start Docker Containers
```bash
docker-compose up -d
```

Wait for services to be ready (check logs):
```bash
docker-compose logs -f app
```

Look for "ready to handle connections" in db logs.

### 4. Install PHP Dependencies
```bash
docker-compose exec app composer install
```

### 5. Generate Application Key
```bash
docker-compose exec app php artisan key:generate
```

### 6. Install Node Dependencies
```bash
docker-compose exec node npm install
```

### 7. Run Database Migrations
```bash
docker-compose exec app php artisan migrate
```

### 8. Seed Demo Data
```bash
docker-compose exec app php artisan db:seed
```

### 9. Build Frontend Assets
```bash
docker-compose exec node npm run build
```

### 10. Access Application
- **Web App**: http://localhost:8080
- **Mailhog**: http://localhost:8025
- **API**: http://localhost/api:8080

---

## Demo Credentials

### Owner Account
- **Email**: owner@cleansync.local
- **Password**: password
- **Capabilities**: Manage units, create requests, view earnings

### Cleaner Account 1
- **Email**: cleaner1@cleansync.local
- **Password**: password
- **Capabilities**: Browse jobs, accept requests, view earnings

### Cleaner Account 2
- **Email**: cleaner2@cleansync.local
- **Password**: password
- **Capabilities**: Same as Cleaner 1

### Admin Account
- **Email**: admin@cleansync.local
- **Password**: password
- **Capabilities**: Manage plans, users, system settings

---

## Development Workflow

### Watch Mode (Development)
To automatically rebuild assets on changes:

```bash
# Terminal 1: PHP development server
docker-compose up app db web

# Terminal 2: Node watch mode
docker-compose exec -it node npm run dev
```

The Vite dev server will auto-reload on component changes.

### Database Commands

#### View Database
```bash
docker-compose exec db mysql -u cleansync -ppassword cleansync
```

#### Run Fresh Migrations
```bash
docker-compose exec app php artisan migrate:fresh --seed
```

#### Create Migration
```bash
docker-compose exec app php artisan make:migration create_table_name --create=table_name
```

#### Run Specific Migration
```bash
docker-compose exec app php artisan migrate --step
```

### Artisan Commands

```bash
# Clear application cache
docker-compose exec app php artisan cache:clear

# Create new controller
docker-compose exec app php artisan make:controller NameController

# Create new model
docker-compose exec app php artisan make:model ModelName -m

# Run tinker (interactive shell)
docker-compose exec app php artisan tinker
```

### Logs and Debugging

```bash
# View all container logs
docker-compose logs -f

# View specific service logs
docker-compose logs -f app
docker-compose logs -f db
docker-compose logs -f node

# View last 100 lines
docker-compose logs -f --tail=100 app

# Search logs for errors
docker-compose logs app | grep -i error
```

### Code Quality

```bash
# Run Pint (Laravel code style fixer)
docker-compose exec app php artisan pint

# Run Pint in inspection mode (no changes)
docker-compose exec app php artisan pint --test
```

---

## Testing

### Run Test Suite
```bash
docker-compose exec app php artisan test
```

### Run Specific Test
```bash
docker-compose exec app php artisan test tests/Feature/CleaningRequestTest.php
```

### Run Tests with Coverage
```bash
docker-compose exec app php artisan test --coverage
```

### Create Test File
```bash
docker-compose exec app php artisan make:test CleaningRequestTest --feature
```

### Example Test (Race Condition)
```php
// tests/Feature/CleaningRequestRaceTest.php
public function test_atomic_assignment_prevents_double_accept()
{
    $request = CleaningRequest::factory()->create();
    $cleaner1 = User::factory()->cleaner()->create();
    $cleaner2 = User::factory()->cleaner()->create();
    
    // Simulate concurrent accepts
    $this->actingAs($cleaner1)->post("/api/requests/{$request->id}/accept");
    $response = $this->actingAs($cleaner2)->post("/api/requests/{$request->id}/accept");
    
    $response->assertStatus(409);
}
```

---

## Database Operations

### Create Database Backup
```bash
docker-compose exec db mysqldump -u cleansync -ppassword cleansync > backup.sql
```

### Restore Database Backup
```bash
docker-compose exec -T db mysql -u cleansync -ppassword cleansync < backup.sql
```

### Export Table Data
```bash
docker-compose exec db mysqldump -u cleansync -ppassword cleansync cleaning_requests > requests_backup.sql
```

### Reset Database (Development Only)
```bash
docker-compose exec app php artisan migrate:reset
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
```

---

## Frontend Development

### Vue Component Creation

Create a new component in `resources/js/components/`:
```vue
<template>
  <div class="component">
    <!-- Component template -->
  </div>
</template>

<script>
import { ref } from 'vue';

export default {
  name: 'ComponentName',
  setup() {
    // Component logic
    return {};
  },
};
</script>

<style scoped>
/* Component styles */
</style>
```

### Tailwind CSS
All styling uses Tailwind CSS. Classes are applied in templates:
```vue
<div class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
  Button
</div>
```

### Common Patterns

#### API Call with Loading State
```javascript
const loading = ref(false);
const error = ref('');

const fetchData = async () => {
  loading.value = true;
  error.value = '';
  
  try {
    const response = await axios.get('/api/endpoint');
    // Handle response
  } catch (err) {
    error.value = err.response?.data?.message || 'Error occurred';
  } finally {
    loading.value = false;
  }
};
```

#### Form Validation
```vue
<form @submit.prevent="submit">
  <div v-if="errors.email" class="text-red-600">
    {{ errors.email[0] }}
  </div>
  <input v-model="form.email" type="email" />
</form>
```

---

## API Development

### Create New Endpoint

1. **Create Controller Method**:
```bash
docker-compose exec app php artisan make:controller MyController
```

2. **Add Route** in `routes/api.php`:
```php
Route::get('/endpoint', [MyController::class, 'method']);
```

3. **Implement Logic**:
```php
public function method(Request $request)
{
    $validated = $request->validate([
        'field' => 'required|string',
    ]);
    
    return response()->json([
        'message' => 'Success',
        'data' => $validated,
    ]);
}
```

4. **Test with cURL**:
```bash
curl -X GET http://localhost/api/endpoint \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json"
```

---

## Common Issues & Solutions

### Issue: Containers Won't Start
**Solution:**
```bash
# Check port conflicts
lsof -i :80
lsof -i :3306
lsof -i :9000

# Kill conflicting process
kill -9 <PID>

# Rebuild containers
docker-compose down
docker-compose up -d --build
```

### Issue: Database Connection Errors
**Solution:**
```bash
# Check database is running
docker-compose logs db

# Verify credentials in .env
# Wait for MySQL to be ready (can take 30 seconds)
docker-compose exec db mysql -h localhost -u cleansync -ppassword -e "SELECT 1"
```

### Issue: File Permission Errors
**Solution:**
```bash
# Fix ownership in container
docker-compose exec app chown -R www-data:www-data /var/www/storage
docker-compose exec app chmod -R 755 /var/www/storage
```

### Issue: Composer Install Fails
**Solution:**
```bash
# Clear cache and retry
docker-compose exec app composer clear-cache
docker-compose exec app composer install --no-cache
```

### Issue: NPM Dependencies Not Installed
**Solution:**
```bash
# Remove and reinstall
docker-compose exec node rm -rf node_modules package-lock.json
docker-compose exec node npm install
```

### Issue: Frontend Assets Not Loading
**Solution:**
```bash
# Rebuild assets
docker-compose exec node npm run build

# Clear config cache
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan view:cache
```

---

## Debugging

### Enable Query Logging
In `bootstrap/app.php`:
```php
if ($this->environment('local')) {
    \DB::listen(function ($query) {
        \Log::info($query->sql);
    });
}
```

### Use Tinker for Interactive Debugging
```bash
docker-compose exec app php artisan tinker

>>> $user = User::first();
>>> $user->subscriptionPlan;
>>> exit
```

### Database Query Builder Debug
```php
$query = CleaningRequest::where('status', 'open');
dump($query->toSql()); // Shows SQL
dump($query->getBindings()); // Shows parameters
```

### API Request Debugging
Use browser DevTools Network tab:
1. Open http://localhost
2. Press F12 → Network tab
3. Make API call
4. Click request → Response tab

---

## Performance Profiling

### Database Query Performance
```bash
docker-compose exec app php artisan model:prune
docker-compose exec db mysql -u cleansync -ppassword cleansync -e "SELECT * FROM performance_schema.events_statements_summary_by_digest LIMIT 10;"
```

### Memory Usage
```bash
docker stats clean-sync-app
```

### Load Testing (Optional)
```bash
# Install Apache Bench
apt-get install apache2-utils

# Test endpoint
ab -n 100 -c 10 http://localhost/api/health
```

---

## Deployment Preparation

### Pre-Production Checklist
- [ ] Update `.env` with production settings
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_ENV=production`
- [ ] Change all default passwords
- [ ] Verify HTTPS certificates
- [ ] Configure real email service
- [ ] Enable database backups
- [ ] Set up monitoring/alerting
- [ ] Run test suite
- [ ] Perform security audit
- [ ] Load test critical endpoints

### Environment Variables for Production
```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...
LOG_CHANNEL=stack
DB_CONNECTION=mysql
DB_HOST=prod-db.example.com
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_FROM_ADDRESS=noreply@cleansync.com
```

---

## Maintenance Tasks

### Regular Maintenance
```bash
# Daily: Check logs
docker-compose logs --tail=100 app

# Weekly: Backup database
docker-compose exec db mysqldump -u cleansync -ppassword cleansync > backup_$(date +%Y%m%d).sql

# Monthly: Update dependencies
docker-compose exec app composer update
docker-compose exec node npm update

# Clear old logs
docker-compose exec app php artisan log:clear
```

### Database Maintenance
```bash
# Optimize tables
docker-compose exec db mysql -u cleansync -ppassword cleansync -e "OPTIMIZE TABLE users, units, cleaning_requests, messages;"

# Check table integrity
docker-compose exec db mysql -u cleansync -ppassword cleansync -e "CHECK TABLE users, units, cleaning_requests;"
```

---

## Stopping Development Environment

```bash
# Stop all containers (keep volumes)
docker-compose down

# Stop and remove volumes (clean slate)
docker-compose down -v

# Stop specific service
docker-compose stop app
```

---

## Additional Resources

- [Laravel Documentation](https://laravel.com/docs/12.x)
- [Vue.js Documentation](https://vuejs.org)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Docker Compose Reference](https://docs.docker.com/compose/compose-file/)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)

---

## Getting Help

1. **Check logs**: `docker-compose logs -f`
2. **Review API documentation**: `docs/API.md`
3. **Check database schema**: `docs/DATABASE.md`
4. **Search GitHub Issues**: [Link to repo issues]
5. **Create new issue** with:
   - Error message
   - Steps to reproduce
   - Docker version and OS
   - Relevant logs
