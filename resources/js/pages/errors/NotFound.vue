<template>
  <div class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="text-center p-4">
      <div class="mb-4">
        <h1 class="display-1 fw-bold text-primary">404</h1>
      </div>
      <h2 class="fw-bold text-secondary mb-3">Page Not Found</h2>
      <p class="lead text-muted mb-4">The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
      <router-link to="/" class="btn btn-primary rounded-pill px-4">Go to Homepage</router-link>
    </div>
  </div>
</template>

<script setup>
// No script logic needed for a static page
</script>

<style scoped>
.min-vh-100 {
  min-height: 100vh;
}
.text-primary {
  color: #0d6efd !important;
}
.text-secondary {
  color: #6c757d !important;
}
.btn-primary {
  background-color: #0d6efd;
  border-color: #0d6efd;
  color: white;
}
.btn-primary:hover {
  background-color: #0b5ed7;
  border-color: #0a58ca;
}
</style>
