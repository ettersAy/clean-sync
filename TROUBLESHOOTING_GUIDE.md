# CleanSync App - Troubleshooting Guide for AI Agents

## Application Overview

**CleanSync** is a Laravel + Vue.js web application for managing cleaning services between property owners and cleaning professionals. The app runs in Docker containers and features:

- **Frontend**: Vue.js 3 with Vue Router, Tailwind CSS, Axios
- **Backend**: Laravel with Sanctum authentication
- **Database**: MySQL
- **Authentication**: JWT tokens via Laravel Sanctum
- **Features**: Role-based dashboards (Owner, Cleaner, Admin), subscription management, messaging system

## Key Authentication Architecture

### Frontend Structure
- `resources/js/app.js` - Main Vue app with router configuration
- `resources/js/App.vue` - Root component with navigation and auth state
- `resources/js/routes.js` - Route definitions with meta fields
- `resources/js/pages/Login.vue` - Login component
- `resources/js/pages/Register.vue` - Registration component

### Backend Structure
- `app/Http/Controllers/Auth/AuthController.php` - Authentication endpoints
- `app/Http/Middleware/CheckSubscription.php` - Subscription validation
- `routes/api.php` - API route definitions
- `app/Models/User.php` - User model with subscription logic

## Common Authentication Issues & Debugging Steps

### Issue 1: Login/Register Buttons Still Displayed After Login

**Root Causes:**
- Authentication state not updating in App.vue
- API endpoint configuration issues
- Missing route guards

**Debugging Steps:**
1. Check `App.vue` authentication state management
2. Verify axios base URL configuration in `app.js`
3. Check if navigation guards are implemented
4. Test localStorage token storage
5. Verify API endpoints match backend routes

**Files to Examine:**
- `resources/js/App.vue` - Look for `user` reactive variable and `fetchUser()` function
- `resources/js/app.js` - Check axios configuration and router guards
- Browser DevTools - Check Network tab for API calls and Console for errors

### Issue 2: Dashboard Pages Accessible Without Login

**Root Causes:**
- Missing Vue Router navigation guards
- Incorrect route meta field configuration
- Authentication state not being checked

**Debugging Steps:**
1. Check `routes.js` for `requiresAuth` meta fields
2. Verify `router.beforeEach` guard in `app.js`
3. Test token validation in navigation guard
4. Check if unauthorized users are redirected to login

**Files to Examine:**
- `resources/js/routes.js` - Route meta configuration
- `resources/js/app.js` - Navigation guard implementation
- `app/Http/Controllers/Auth/AuthController.php` - User endpoint

### Issue 3: Login Fails Silently (No Error Messages)

**Root Causes:**
- API endpoint mismatches
- Subscription middleware blocking auth endpoints
- Missing error handling in frontend
- CORS or network issues

**Debugging Steps:**
1. Check browser DevTools Network tab for failed requests
2. Verify API endpoints in frontend match backend routes
3. Check Laravel logs in `storage/logs/laravel.log`
4. Test subscription middleware configuration
5. Add console.log statements to login flow

**Files to Examine:**
- `resources/js/pages/Login.vue` - Error handling
- `app/Http/Middleware/CheckSubscription.php` - Allowed routes
- `routes/api.php` - Route definitions
- Browser DevTools - Network and Console tabs

## Critical Configuration Points

### Axios Configuration
```javascript
// resources/js/app.js
axios.defaults.baseURL = '/api';  // Note: No trailing slash
```

### Route Protection
```javascript
// resources/js/routes.js
meta: { 
  requiresAuth: true,     // Requires authentication
  requiresGuest: true,    // Only for unauthenticated users
  role: 'owner'          // Role-based access
}
```

### Subscription Middleware
- Check allowed routes in `CheckSubscription.php`
- Verify route path matching logic
- Ensure auth endpoints are not blocked

### Authentication Flow
1. Login stores token in localStorage
2. Token added to axios headers
3. Navigation guard validates token on route changes
4. App.vue fetches user data for UI state

## Quick Debugging Commands

```bash
# Build frontend assets
npm run build

# Check Docker containers
docker-compose ps

# View Laravel logs
tail -f storage/logs/laravel.log
```

## Common Fix Patterns

### Fix API Endpoints
- Ensure frontend uses correct endpoints (with/without `/api` prefix)
- Check axios base URL configuration
- Verify backend route definitions

### Fix Authentication State
- Implement proper route watching in App.vue
- Add localStorage event listeners for cross-tab sync
- Ensure fetchUser() is called after login

### Fix Route Protection
- Implement router.beforeEach navigation guard
- Handle both authentication and subscription errors
- Properly redirect based on user roles

### Fix Error Handling
- Add comprehensive console.log statements
- Display user-friendly error messages
- Handle different HTTP status codes appropriately

## Testing Checklist

- [ ] User can login successfully
- [ ] Login/register buttons hide after login
- [ ] User name and logout button display after login
- [ ] Dashboard pages require authentication
- [ ] Role-based access works correctly
- [ ] Logout clears authentication state
- [ ] Error messages display properly
- [ ] Subscription errors don't block authentication

This guide should help AI agents quickly identify and fix common authentication issues in the CleanSync application.
