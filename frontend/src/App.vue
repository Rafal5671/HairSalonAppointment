<template>
  <div id="app">
    <NavBar v-if="!isAdminRoute" />
    <RouterView />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import NavBar from '@/components/NavBar.vue'

const route = useRoute()
const isAdminRoute = computed(() => route.path.startsWith('/admin'))
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@300;400;500&display=swap');

*,
*::before,
*::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --cream: #FAF7F2;
  --rose: #C8857A;
  --rose-dk: #A5665C;
  --brown: #3D2B1F;
  --brown-lt: #7A5C4F;
  --gold: #C9A96E;
  --white: #FFFFFF;
  --gray: #F0EBE5;
  --border: #E5DDD6;
  --text: #2C1A10;
  --muted: #8C7166;
  --success: #4CAF7D;
  --danger: #D95F5F;
  --warning: #E8A838;
  --radius: 12px;
  --shadow: 0 4px 24px rgba(60, 30, 15, 0.08);
}

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--cream);
  color: var(--text);
  line-height: 1.6;
  min-height: 100vh;
}

h1,
h2,
h3 {
  font-family: 'Playfair Display', serif;
}

a {
  color: inherit;
  text-decoration: none;
}

button {
  cursor: pointer;
  font-family: inherit;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px 24px;
  border-radius: var(--radius);
  border: none;
  font-size: 15px;
  font-weight: 500;
  transition: all 0.2s;
}

.btn-primary {
  background: var(--rose);
  color: #fff;
}

.btn-primary:hover {
  background: var(--rose-dk);
  transform: translateY(-1px);
}

.btn-secondary {
  background: transparent;
  color: var(--rose);
  border: 1.5px solid var(--rose);
}

.btn-secondary:hover {
  background: var(--rose);
  color: #fff;
}

.btn-ghost {
  background: transparent;
  color: var(--muted);
}

.btn-ghost:hover {
  color: var(--text);
  background: var(--gray);
}

.btn-danger {
  background: var(--danger);
  color: #fff;
}

.btn-sm {
  padding: 7px 14px;
  font-size: 13px;
}

.btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none !important;
}

.card {
  background: var(--white);
  border-radius: var(--radius);
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
  padding: 24px;
}

.badge {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
}

.badge-pending {
  background: #FEF3CD;
  color: #856404;
}

.badge-confirmed {
  background: #D1FAE5;
  color: #065F46;
}

.badge-cancelled {
  background: #FEE2E2;
  color: #991B1B;
}

.badge-completed {
  background: #DBEAFE;
  color: #1E40AF;
}

input,
select,
textarea {
  width: 100%;
  padding: 11px 14px;
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  background: var(--white);
  font-family: inherit;
  font-size: 15px;
  color: var(--text);
  transition: border-color 0.2s;
  outline: none;
}

input:focus,
select:focus,
textarea:focus {
  border-color: var(--rose);
}

label {
  display: block;
  font-size: 13px;
  font-weight: 500;
  color: var(--brown-lt);
  margin-bottom: 6px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0;
  margin-bottom: 18px;
}

.page {
  max-width: 1100px;
  margin: 0 auto;
  padding: 40px 24px;
}

.section-title {
  font-size: 28px;
  font-weight: 600;
  color: var(--brown);
  margin-bottom: 4px;
}

.section-sub {
  color: var(--muted);
  margin-bottom: 32px;
}
</style>
