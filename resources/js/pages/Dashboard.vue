<template>
  <div class="space-y-6">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    </div>

    <div v-if="!user" class="text-center py-12">
      <p class="text-gray-600 mb-4">Please log in to continue</p>
      <router-link to="/login" class="text-blue-600 hover:text-blue-900">
        Go to login
      </router-link>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900">Role</h3>
        <p class="text-2xl text-blue-600 mt-2">{{ user.role }}</p>
      </div>
      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900">Name</h3>
        <p class="text-xl text-gray-700 mt-2">{{ user.name }}</p>
      </div>
      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900">Subscription Status</h3>
        <p class="text-sm text-gray-700 mt-2">{{ subscriptionStatus }}</p>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

export default {
  name: 'Dashboard',
  setup() {
    const user = ref(null);

    const subscriptionStatus = computed(() => {
      if (!user.value) return 'N/A';
      if (!user.value.subscription_expires_at) return 'No active subscription';
      const expiresAt = new Date(user.value.subscription_expires_at);
      return expiresAt > new Date() ? 'Active' : 'Expired';
    });

    onMounted(async () => {
      try {
        const response = await axios.get('/auth/user');
        user.value = response.data.user;
      } catch (error) {
        // User not authenticated
      }
    });

    return {
      user,
      subscriptionStatus,
    };
  },
};
</script>
