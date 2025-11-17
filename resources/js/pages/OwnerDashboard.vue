<template>
  <div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-900">Owner Dashboard</h1>
    <p class="text-gray-600">Manage your units and cleaning requests</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <router-link to="/owner/units" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">My Units</h3>
        <p class="text-gray-600 mt-2">Manage your properties</p>
      </router-link>

      <router-link to="/owner/requests" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Cleaning Requests</h3>
        <p class="text-gray-600 mt-2">View and manage requests</p>
      </router-link>

      <router-link to="/owner/earnings" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Outstanding Totals</h3>
        <p class="text-gray-600 mt-2">View amounts owed to cleaners</p>
      </router-link>

      <router-link to="/owner/messages" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Messages</h3>
        <p class="text-gray-600 mt-2">Communicate with cleaners</p>
      </router-link>
    </div>
  </div>
</template>

<script>
export default {
  name: 'OwnerDashboard',
};
</script>
