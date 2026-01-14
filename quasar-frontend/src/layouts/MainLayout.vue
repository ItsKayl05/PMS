<template>
  <div class="layout">
    <q-header elevated class="bg-primary text-white">
      <q-toolbar>
        <q-toolbar-title>
          <div class="text-h6">Project Management System</div>
        </q-toolbar-title>
        <q-space />
        <q-btn flat label="Projects" to="/" />
        <q-btn flat label="Docs" />
        <q-btn flat round dense icon="account_circle" />
      </q-toolbar>
    </q-header>

    <q-page-container>
      <router-view />
    </q-page-container>

    <q-footer class="bg-grey-8 text-white text-center q-py-md">
      <p class="q-ma-none">© 2024 Project Management System. All rights reserved.</p>
    </q-footer>
  </div>
</template>

<script setup>
// Main layout component
</script>

<style scoped>
.layout {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

:deep(.q-page-container) {
  flex: 1;
}
</style>
