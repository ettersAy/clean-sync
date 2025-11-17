<template>
  <div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
    <p class="text-gray-600">System management and monitoring</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <router-link to="/admin/plans" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Subscription Plans</h3>
        <p class="text-gray-600 mt-2">Manage plans and features</p>
      </router-link>

      <router-link to="/admin/users" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Users</h3>
        <p class="text-gray-600 mt-2">Manage user accounts</p>
      </router-link>

      <router-link to="/admin/analytics" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Analytics</h3>
        <p class="text-gray-600 mt-2">System metrics and reports</p>
      </router-link>

      <router-link to="/admin/audit" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
        <h3 class="text-lg font-semibold text-gray-900">Audit Logs</h3>
        <p class="text-gray-600 mt-2">View system activity</p>
      </router-link>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AdminDashboard',
};
</script>
