<template>
  <div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-900">Cleaner Dashboard</h1>
    <p class="text-gray-600">Find and manage cleaning jobs</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <router-link to="/cleaner/available" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Available Jobs</h3>
        <p class="text-gray-600 mt-2">Browse and accept requests</p>
      </router-link>

      <router-link to="/cleaner/assigned" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">My Jobs</h3>
        <p class="text-gray-600 mt-2">View assigned tasks</p>
      </router-link>

      <router-link to="/cleaner/earnings" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Earnings</h3>
        <p class="text-gray-600 mt-2">View totals owed by owners</p>
      </router-link>

      <router-link to="/cleaner/messages" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Messages</h3>
        <p class="text-gray-600 mt-2">Communicate with owners</p>
      </router-link>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CleanerDashboard',
};
</script>
