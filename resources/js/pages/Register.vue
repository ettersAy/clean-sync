<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4">
    <div class="max-w-md w-full space-y-8">
      <div>
        <h1 class="text-3xl font-bold text-blue-600">CleanSync</h1>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          Create your account
        </h2>
      </div>

      <form @submit.prevent="submit" class="mt-8 space-y-6">
        <div v-if="error" class="rounded-md bg-red-50 p-4">
          <p class="text-sm text-red-700">{{ error }}</p>
        </div>

        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            required
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500"
          />
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            required
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500"
          />
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            required
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500"
          />
        </div>

        <div>
          <label for="role" class="block text-sm font-medium text-gray-700">I am a:</label>
          <select
            id="role"
            v-model="form.role"
            required
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500"
          >
            <option value="">Select...</option>
            <option value="owner">Property Owner</option>
            <option value="cleaner">Cleaning Professional</option>
          </select>
        </div>

        <div v-if="form.role === 'owner'">
          <label for="company" class="block text-sm font-medium text-gray-700">Company Name (Optional)</label>
          <input
            id="company"
            v-model="form.company_name"
            type="text"
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500"
          />
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-50"
        >
          {{ loading ? 'Creating account...' : 'Create account' }}
        </button>
      </form>

      <p class="text-center text-sm text-gray-600">
        Already have an account?
        <router-link to="/login" class="text-blue-600 hover:text-blue-900">
          Sign in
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
  name: 'Register',
  setup() {
    const form = ref({
      name: '',
      email: '',
      password: '',
      role: '',
      company_name: '',
    });
    const error = ref('');
    const loading = ref(false);
    const router = useRouter();

    const submit = async () => {
      error.value = '';
      loading.value = true;

      try {
        const response = await axios.post('/auth/register', form.value);
        localStorage.setItem('auth_token', response.data.token);
        axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.token}`;

        const role = response.data.user.role;
        if (role === 'owner') {
          router.push('/owner');
        } else if (role === 'cleaner') {
          router.push('/cleaner');
        }
      } catch (err) {
        error.value = err.response?.data?.message || 'Registration failed';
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
