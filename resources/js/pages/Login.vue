<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div>
        <h1 class="text-3xl font-bold text-blue-600">CleanSync</h1>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          Sign in to your account
        </h2>
      </div>

      <form @submit.prevent="submit" class="mt-8 space-y-6">
        <div v-if="error" class="rounded-md bg-red-50 p-4">
          <p class="text-sm text-red-700">{{ error }}</p>
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">
            Email address
          </label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            required
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            placeholder="your@email.com"
          />
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">
            Password
          </label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            required
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
          />
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-50"
        >
          {{ loading ? 'Signing in...' : 'Sign in' }}
        </button>
      </form>

      <p class="text-center text-sm text-gray-600">
        Don't have an account?
        <router-link to="/register" class="text-blue-600 hover:text-blue-900">
          Register here
        </router-link>
      </p>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

export default {
  name: 'Login',
  setup() {
    const form = ref({
      email: '',
      password: '',
    });
    const error = ref('');
    const loading = ref(false);
    const router = useRouter();

    const submit = async () => {
      error.value = '';
      loading.value = true;

      try {
        console.log('Attempting login with:', form.value);
        const response = await axios.post('/auth/login', form.value);
        console.log('Login response:', response.data);
        
        localStorage.setItem('auth_token', response.data.token);
        axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.token}`;

        // Redirect based on role
        const role = response.data.user.role;
        console.log('User role:', role);
        
        if (role === 'owner') {
          router.push('/owner');
        } else if (role === 'cleaner') {
          router.push('/cleaner');
        } else if (role === 'admin') {
          router.push('/admin');
        } else {
          router.push('/');
        }
      } catch (err) {
        console.error('Login error:', err);
        console.error('Error response:', err.response);
        error.value = err.response?.data?.message || 'Login failed. Please check console for details.';
      } finally {
        loading.value = false;
      }
    };

    return {
      form,
      error,
      loading,
      submit,
    };
  },
};
</script>
