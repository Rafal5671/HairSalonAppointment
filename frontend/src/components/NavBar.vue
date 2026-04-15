<template>
  <nav class="navbar">
    <div class="nav-inner">
      <RouterLink to="/" class="nav-logo">
        <span class="logo-icon">✦</span>
        <span>Atelier Beauty</span>
      </RouterLink>

      <div class="nav-links">
        <RouterLink to="/">Strona główna</RouterLink>
        <RouterLink v-if="auth.isLoggedIn" to="/book">Rezerwacja</RouterLink>
        <RouterLink v-if="auth.isLoggedIn" to="/my-bookings">Moje wizyty</RouterLink>
        <RouterLink v-if="auth.isAdmin" to="/admin">Panel admina</RouterLink>
      </div>

      <div class="nav-actions">
        <template v-if="auth.isLoggedIn">
          <span class="nav-user">{{ auth.user?.name }}</span>
          <button class="btn btn-ghost btn-sm" @click="handleLogout">Wyloguj</button>
        </template>
        <template v-else>
          <RouterLink to="/login" class="btn btn-ghost btn-sm">Zaloguj</RouterLink>
          <RouterLink to="/register" class="btn btn-primary btn-sm">Zarejestruj się</RouterLink>
        </template>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

function handleLogout() {
  auth.logout()
  router.push('/login')
}
</script>

<style scoped>
.navbar {
  background: var(--white);
  border-bottom: 1px solid var(--border);
  position: sticky;
  top: 0;
  z-index: 100;
}

.nav-inner {
  max-width: 1100px;
  margin: 0 auto;
  padding: 0 24px;
  height: 64px;
  display: flex;
  align-items: center;
  gap: 32px;
}

.nav-logo {
  font-family: 'Playfair Display', serif;
  font-size: 20px;
  font-weight: 600;
  color: var(--brown);
  display: flex;
  align-items: center;
  gap: 8px;
  white-space: nowrap;
}

.logo-icon {
  color: var(--rose);
  font-size: 14px;
}

.nav-links {
  display: flex;
  gap: 24px;
  flex: 1;
}

.nav-links a {
  font-size: 14px;
  color: var(--muted);
  font-weight: 500;
  transition: color 0.2s;
}

.nav-links a:hover,
.nav-links a.router-link-active {
  color: var(--rose);
}

.nav-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-left: auto;
}

.nav-user {
  font-size: 14px;
  color: var(--muted);
  font-weight: 500;
}
</style>
