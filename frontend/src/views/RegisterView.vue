<template>
  <div class="auth-page">
    <div class="auth-card card">
      <div class="auth-header">
        <RouterLink to="/" class="auth-logo">✦ Atelier Beauty</RouterLink>
        <h2>Załóż konto</h2>
        <p>Rejestracja zajmuje mniej niż minutę</p>
      </div>
      <form @submit.prevent="handleRegister">
        <div class="form-group">
          <label>Imię i nazwisko</label>
          <input v-model="form.name" type="text" placeholder="Anna Kowalska" required />
        </div>
        <div class="form-group">
          <label>Adres e-mail</label>
          <input v-model="form.email" type="email" placeholder="anna@example.pl" required />
        </div>
        <div class="form-group">
          <label>Numer telefonu (opcjonalnie)</label>
          <input v-model="form.phone" type="tel" placeholder="600 100 200" />
        </div>
        <div class="form-group">
          <label>Hasło (min. 6 znaków)</label>
          <input v-model="form.password" type="password" placeholder="Ustaw bezpieczne hasło" required />
        </div>
        <div v-if="error" class="alert-error">{{ error }}</div>
        <button type="submit" class="btn btn-primary" style="width:100%" :disabled="loading">
          {{ loading ? 'Tworzenie konta...' : 'Zarejestruj się' }}
        </button>
      </form>
      <p class="auth-footer">
        Masz już konto? <RouterLink to="/login">Zaloguj się</RouterLink>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const loading = ref(false)
const error = ref('')
const form = ref({ name: '', email: '', phone: '', password: '' })

async function handleRegister() {
  loading.value = true
  error.value = ''
  try {
    await auth.register(form.value)
    router.push('/book')
  } catch (e) {
    error.value = e.response?.data?.error || 'Błąd rejestracji'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.auth-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  background: var(--cream);
}

.auth-card {
  width: 100%;
  max-width: 420px;
}

.auth-header {
  text-align: center;
  margin-bottom: 28px;
}

.auth-logo {
  font-family: 'Playfair Display', serif;
  font-size: 18px;
  color: var(--rose);
  display: block;
  margin-bottom: 20px;
}

.auth-header h2 {
  font-size: 26px;
  margin-bottom: 6px;
}

.auth-header p {
  color: var(--muted);
  font-size: 14px;
}

.alert-error {
  background: #FEE2E2;
  color: #991B1B;
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 14px;
}

.auth-footer {
  text-align: center;
  margin-top: 20px;
  font-size: 14px;
  color: var(--muted);
}

.auth-footer a {
  color: var(--rose);
  font-weight: 500;
}
</style>
