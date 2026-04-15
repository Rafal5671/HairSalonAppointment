<template>
  <div class="admin-shell">
    <aside class="sidebar">
      <div class="sb-logo">
        <RouterLink to="/">✦ Atelier</RouterLink>
        <span class="sb-badge">Admin</span>
      </div>
      <nav class="sb-nav">
        <RouterLink to="/admin" class="sb-link" active-class="sb-active" exact-active-class="sb-active">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="1" y="1" width="5" height="5" rx="1" />
            <rect x="10" y="1" width="5" height="5" rx="1" />
            <rect x="1" y="10" width="5" height="5" rx="1" />
            <rect x="10" y="10" width="5" height="5" rx="1" />
          </svg>
          Dashboard
        </RouterLink>
        <RouterLink to="/admin/bookings" class="sb-link" active-class="sb-active" exact-active-class="sb-active">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="2" y="2" width="12" height="12" rx="1.5" />
            <path d="M2 6h12M6 2v4M10 2v4" />
          </svg>
          Rezerwacje
        </RouterLink>
        <RouterLink to="/admin/services" class="sb-link" active-class="sb-active" exact-active-class="sb-active">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="8" cy="8" r="6" />
            <path d="M8 5v3l2 1" />
          </svg>
          Usługi
        </RouterLink>
        <RouterLink to="/admin/staff" class="sb-link" active-class="sb-active" exact-active-class="sb-active">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="8" cy="5" r="3" />
            <path d="M2 14c0-3 2.7-5 6-5s6 2 6 5" />
          </svg>
          Pracownicy
        </RouterLink>
        <RouterLink to="/admin/users" class="sb-link" active-class="sb-active" exact-active-class="sb-active">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="6" cy="5" r="3" />
            <path d="M1 14c0-2.5 2.2-4.5 5-4.5" />
            <circle cx="12" cy="9" r="2.5" />
            <path d="M12 11.5v3M10.5 13h3" />
          </svg>
          Klienci
        </RouterLink>
      </nav>
      <div class="sb-footer">
        <button class="sb-logout" @click="handleLogout">
          <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M5 7h7M9 5l2 2-2 2M5 2H3a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h2" />
          </svg>
          Wyloguj
        </button>
      </div>
    </aside>
    <main class="admin-main">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()
function handleLogout() { auth.logout(); router.push('/login') }
</script>

<style scoped>
.admin-shell {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  width: 220px;
  flex-shrink: 0;
  background: var(--brown);
  color: var(--cream);
  display: flex;
  flex-direction: column;
  position: sticky;
  top: 0;
  height: 100vh;
}

.sb-logo {
  padding: 24px 20px 20px;
  font-family: 'Playfair Display', serif;
  font-size: 18px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  display: flex;
  align-items: center;
  gap: 8px;
}

.sb-logo a {
  color: var(--cream);
}

.sb-badge {
  font-size: 10px;
  background: var(--rose);
  color: #fff;
  padding: 2px 7px;
  border-radius: 10px;
  font-family: 'DM Sans', sans-serif;
  font-weight: 500;
}

.sb-nav {
  flex: 1;
  padding: 16px 12px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.sb-link {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  border-radius: 8px;
  color: rgba(250, 247, 242, 0.65);
  font-size: 14px;
  font-weight: 500;
  transition: all 0.15s;
}

.sb-link:hover {
  background: rgba(255, 255, 255, 0.08);
  color: var(--cream);
}

.sb-active {
  background: var(--rose);
  color: #fff;
}

.sb-link.router-link-active:hover,
.sb-link.router-link-exact-active:hover,
.sb-active:hover {
  background: var(--rose);
  color: #fff;
  cursor: default;
}

.sb-footer {
  padding: 16px 12px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.sb-logout {
  display: flex;
  align-items: center;
  gap: 8px;
  background: none;
  border: none;
  color: rgba(250, 247, 242, 0.5);
  font-size: 13px;
  cursor: pointer;
  padding: 8px 12px;
  border-radius: 8px;
  transition: all 0.15s;
  width: 100%;
}

.sb-logout:hover {
  color: var(--cream);
  background: rgba(255, 255, 255, 0.08);
}

.admin-main {
  flex: 1;
  padding: 32px;
  background: var(--cream);
  overflow-y: auto;
}
</style>
