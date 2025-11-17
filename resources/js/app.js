import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import axios from 'axios';
import App from './App.vue';
import routes from './routes';

const app = createApp(App);

// Configure axios
axios.defaults.baseURL = '/api';

// Add auth token to all requests if available
const token = localStorage.getItem('auth_token');
if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

// Axios interceptor for auth errors
axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response?.status === 401) {
            localStorage.removeItem('auth_token');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

const router = createRouter({
    history: createWebHistory(),
    routes: routes,
});

// Navigation guard for authentication
router.beforeEach(async (to, from, next) => {
    const token = localStorage.getItem('auth_token');
    
    // Check if route requires authentication
    if (to.meta.requiresAuth) {
        if (!token) {
            // No token, redirect to login
            next('/login');
            return;
        }
        
        try {
            // Verify token is still valid by fetching user
            const response = await axios.get('/auth/user');
            const user = response.data.user;
            
            // Check role if required
            if (to.meta.role && user.role !== to.meta.role) {
                // User doesn't have required role, redirect to appropriate dashboard
                if (user.role === 'owner') {
                    next('/owner');
                } else if (user.role === 'cleaner') {
                    next('/cleaner');
                } else if (user.role === 'admin') {
                    next('/admin');
                } else {
                    next('/');
                }
                return;
            }
            
            next();
        } catch (error) {
            console.error('Auth check failed:', error);
            
            // Handle subscription errors differently - don't log out user
            if (error.response?.status === 403 && error.response?.data?.message?.includes('Subscription')) {
                // User is authenticated but subscription expired, allow access to subscription pages
                if (to.path === '/plans' || to.path.startsWith('/subscribe')) {
                    next();
                    return;
                }
                // For other routes, redirect to subscription page or show message
                // For now, allow access but user will see subscription message in the app
                next();
                return;
            }
            
            // Token is invalid, redirect to login
            localStorage.removeItem('auth_token');
            delete axios.defaults.headers.common['Authorization'];
            next('/login');
            return;
        }
    } else if (to.meta.requiresGuest && token) {
        // User is logged in but trying to access guest-only pages (login/register)
        try {
            const response = await axios.get('/auth/user');
            const user = response.data.user;
            
            // Redirect to appropriate dashboard based on role
            if (user.role === 'owner') {
                next('/owner');
            } else if (user.role === 'cleaner') {
                next('/cleaner');
            } else if (user.role === 'admin') {
                next('/admin');
            } else {
                next('/');
            }
            return;
        } catch (error) {
            console.error('Guest route auth check failed:', error);
            // Token is invalid, allow access to guest page
            localStorage.removeItem('auth_token');
            delete axios.defaults.headers.common['Authorization'];
            next();
            return;
        }
    } else {
        next();
    }
});

app.use(router);
app.mount('#app');
