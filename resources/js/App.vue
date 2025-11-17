<template>
  <div id="app" class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <router-link to="/" class="flex items-center text-xl font-bold text-blue-600">
              CleanSync
            </router-link>
          </div>
          <div class="flex items-center space-x-4">
            <template v-if="user">
              <span class="text-gray-600">{{ user.name }}</span>
              <button @click="logout" class="text-gray-600 hover:text-gray-900">
                Logout
              </button>
            </template>
            <template v-else>
              <router-link to="/login" class="text-gray-600 hover:text-gray-900">
                Login
              </router-link>
              <router-link to="/register" class="text-blue-600 hover:text-blue-900">
                Register
              </router-link>
            </template>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
      <router-view />
    </main>
  </div>
</template>

<script>
import { ref, onMounted, watch } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';

export default {
  name: 'App',
  setup() {
    const user = ref(null);
    const router = useRouter();
    const route = useRoute();

    const fetchUser = async () => {
      try {
        const token = localStorage.getItem('auth_token');
        if (!token) {
          user.value = null;
          return;
        }

        // Set authorization header for the request
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
        
        const response = await axios.get('/auth/user');
        user.value = response.data.user;
      } catch (error) {
        console.error('Fetch user error:', error);
        localStorage.removeItem('auth_token');
        delete axios.defaults.headers.common['Authorization'];
        user.value = null;
      }
    };

    const logout = async () => {
      try {
        await axios.post('/auth/logout');
      } catch (error) {
        console.error('Logout error:', error);
      } finally {
        localStorage.removeItem('auth_token');
        delete axios.defaults.headers.common['Authorization'];
        user.value = null;
        router.push('/login');
      }
    };

    // Fetch user on mount
    onMounted(() => {
      fetchUser();
    });

    // Watch for route changes to update auth state
    watch(
      () => route.path,
      async () => {
        // Always fetch user when route changes to ensure auth state is current
        if (localStorage.getItem('auth_token')) {
          await fetchUser();
        }
      }
    );

    // Watch for localStorage changes (for cross-tab auth state sync)
    window.addEventListener('storage', (event) => {
      if (event.key === 'auth_token') {
        if (event.newValue) {
          fetchUser();
        } else {
          user.value = null;
        }
      }
    });

    return {
      user,
      logout,
    };
  },
};
</script>

<style scoped>
/* Global styles handled by Tailwind */
</style>
