<template>
  <div class="text-center py-12">
    <h1 class="text-4xl font-bold text-gray-900">Page Not Found</h1>
    <p class="text-gray-600 mt-4">The page you're looking for doesn't exist.</p>
    <router-link to="/" class="text-blue-600 hover:text-blue-900 mt-4 inline-block">
      Go back home
    </router-link>
  </div>
</template>

<script>
export default {
  name: 'NotFound',
};
</script>
