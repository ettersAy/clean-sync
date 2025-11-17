import Login from './pages/Login.vue';
import Register from './pages/Register.vue';
import Dashboard from './pages/Dashboard.vue';
import OwnerDashboard from './pages/OwnerDashboard.vue';
import CleanerDashboard from './pages/CleanerDashboard.vue';
import AdminDashboard from './pages/AdminDashboard.vue';
import NotFound from './pages/NotFound.vue';

export default [
    {
        path: '/',
        name: 'Home',
        component: Dashboard,
        meta: { requiresAuth: true },
    },
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: { requiresGuest: true },
    },
    {
        path: '/register',
        name: 'Register',
        component: Register,
        meta: { requiresGuest: true },
    },
    {
        path: '/owner',
        name: 'OwnerDashboard',
        component: OwnerDashboard,
        meta: { requiresAuth: true, role: 'owner' },
    },
    {
        path: '/cleaner',
        name: 'CleanerDashboard',
        component: CleanerDashboard,
        meta: { requiresAuth: true, role: 'cleaner' },
    },
    {
        path: '/admin',
        name: 'AdminDashboard',
        component: AdminDashboard,
        meta: { requiresAuth: true, role: 'admin' },
    },
    {
        path: '/:pathMatch(.*)*',
        component: NotFound,
    },
];
