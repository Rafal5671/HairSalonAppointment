<template>
  <div class="page">
    <div class="page-header">
      <div>
        <h1 class="section-title">Moje wizyty</h1>
        <p class="section-sub">Historia i nadchodzące rezerwacje</p>
      </div>
      <RouterLink to="/book" class="btn btn-primary">+ Nowa rezerwacja</RouterLink>
    </div>

    <div v-if="loading" class="loading">Ładowanie wizyt...</div>
    <div v-else-if="!bookings.length" class="empty-state">
      <div class="es-icon">📅</div>
      <h3>Brak wizyt</h3>
      <p>Nie masz jeszcze żadnych rezerwacji.</p>
      <RouterLink to="/book" class="btn btn-primary">Umów pierwszą wizytę</RouterLink>
    </div>
    <div v-else>
      <div class="filters">
        <button v-for="f in filters" :key="f.value" :class="['filter-btn', { active: activeFilter === f.value }]"
          @click="activeFilter = f.value">
          {{ f.label }}
        </button>
      </div>

      <div class="bookings-list">
        <div v-for="b in filtered" :key="b.id" class="booking-card card">
          <div class="bc-left">
            <div class="bc-date">
              <span class="bc-day">{{ dayNum(b.date) }}</span>
              <span class="bc-mon">{{ monthName(b.date) }}</span>
            </div>
          </div>
          <div class="bc-main">
            <div class="bc-top">
              <span class="bc-service">{{ b.service_name }}</span>
              <span :class="['badge', `badge-${b.status}`]">{{ statusLabel(b.status) }}</span>
            </div>
            <div class="bc-details">
              <span>⏰ {{ b.start_time?.slice(0, 5) }}</span>
              <span>👩 {{ b.staff_name }}</span>
              <span>⏱ {{ b.duration_min }} min</span>
            </div>
          </div>
          <div class="bc-right">
            <div class="bc-price">{{ b.price }} zł</div>
            <button v-if="b.status === 'pending' || b.status === 'confirmed'" class="btn btn-ghost btn-sm cancel-btn"
              @click="cancelBooking(b.id)">
              Anuluj
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/api/client'

const bookings = ref([])
const loading = ref(true)
const activeFilter = ref('all')

const filters = [
  { value: 'all', label: 'Wszystkie' },
  { value: 'upcoming', label: 'Nadchodzące' },
  { value: 'completed', label: 'Zakończone' },
  { value: 'cancelled', label: 'Anulowane' },
]

const filtered = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  if (activeFilter.value === 'all') return bookings.value
  if (activeFilter.value === 'upcoming') return bookings.value.filter(b => b.date >= today && b.status !== 'cancelled')
  if (activeFilter.value === 'completed') return bookings.value.filter(b => b.status === 'completed')
  if (activeFilter.value === 'cancelled') return bookings.value.filter(b => b.status === 'cancelled')
  return bookings.value
})

function statusLabel(s) {
  return { pending: 'Oczekuje', confirmed: 'Potwierdzona', cancelled: 'Anulowana', completed: 'Zakończona' }[s] || s
}

function dayNum(d) { return new Date(d).getDate() }
function monthName(d) { return new Date(d).toLocaleDateString('pl-PL', { month: 'short', year: 'numeric' }) }

async function cancelBooking(id) {
  if (!confirm('Czy na pewno chcesz anulować tę wizytę?')) return
  await api.delete(`/bookings/${id}`)
  await loadBookings()
}

async function loadBookings() {
  loading.value = true
  const { data } = await api.get('/bookings')
  bookings.value = data
  loading.value = false
}

onMounted(loadBookings)
</script>

<style scoped>
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 32px;
}

.filters {
  display: flex;
  gap: 8px;
  margin-bottom: 24px;
}

.filter-btn {
  padding: 8px 16px;
  border-radius: 20px;
  border: 1.5px solid var(--border);
  background: var(--white);
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  color: var(--muted);
  transition: all 0.15s;
}

.filter-btn:hover {
  border-color: var(--rose);
  color: var(--rose);
}

.filter-btn.active {
  background: var(--rose);
  color: #fff;
  border-color: var(--rose);
}

.bookings-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.booking-card {
  display: flex;
  align-items: center;
  gap: 20px;
  padding: 20px 24px;
}

.bc-left {
  flex-shrink: 0;
}

.bc-date {
  width: 60px;
  height: 60px;
  border-radius: 12px;
  background: var(--cream);
  border: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.bc-day {
  font-size: 22px;
  font-weight: 700;
  font-family: 'Playfair Display', serif;
  line-height: 1;
}

.bc-mon {
  font-size: 11px;
  color: var(--muted);
}

.bc-main {
  flex: 1;
}

.bc-top {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 8px;
}

.bc-service {
  font-weight: 600;
  font-size: 16px;
}

.bc-details {
  display: flex;
  gap: 16px;
  font-size: 13px;
  color: var(--muted);
}

.bc-right {
  text-align: right;
  flex-shrink: 0;
}

.bc-price {
  font-size: 18px;
  font-weight: 600;
  color: var(--rose);
  margin-bottom: 6px;
}

.cancel-btn {
  color: var(--danger);
}

.empty-state {
  text-align: center;
  padding: 80px 0;
}

.es-icon {
  font-size: 48px;
  margin-bottom: 16px;
}

.empty-state h3 {
  font-size: 22px;
  margin-bottom: 8px;
}

.empty-state p {
  color: var(--muted);
  margin-bottom: 24px;
}

.loading {
  color: var(--muted);
  padding: 40px 0;
}
</style>
