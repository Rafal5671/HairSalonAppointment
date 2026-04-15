<template>
  <div>
    <h1 class="section-title">Dashboard</h1>
    <p class="section-sub">Przegląd działalności salonu</p>

    <div class="stats-grid" v-if="stats">
      <div class="stat-card" v-for="s in statCards" :key="s.label">
        <div class="stat-icon" :style="{ background: s.bg }">{{ s.icon }}</div>
        <div class="stat-body">
          <div class="stat-val">{{ s.value }}</div>
          <div class="stat-label">{{ s.label }}</div>
        </div>
      </div>
    </div>

    <div class="dash-grid" v-if="stats">
      <div class="card">
        <h3 class="card-title">Ostatnie rezerwacje</h3>
        <table class="mini-table">
          <thead>
            <tr>
              <th>Klient</th>
              <th>Usługa</th>
              <th>Data</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="b in stats.recent_bookings" :key="b.id">
              <td>{{ b.client_name }}</td>
              <td>{{ b.service_name }}</td>
              <td>{{ formatDate(b.date) }} {{ b.start_time?.slice(0, 5) }}</td>
              <td><span :class="['badge', `badge-${b.status}`]">{{ statusLabel(b.status) }}</span></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="card">
        <h3 class="card-title">Popularne usługi</h3>
        <div class="pop-list">
          <div v-for="(s, i) in stats.popular_services" :key="s.name" class="pop-item">
            <span class="pop-rank">{{ i + 1 }}</span>
            <span class="pop-name">{{ s.name }}</span>
            <span class="pop-count">{{ s.total }} wizyt</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/api/client'

const stats = ref(null)

const statCards = computed(() => !stats.value ? [] : [
  { icon: '📅', label: 'Wszystkich rezerwacji', value: stats.value.total_bookings, bg: '#FFF5F4' },
  { icon: '📆', label: 'Dzisiaj', value: stats.value.today_bookings, bg: '#F0FDF4' },
  { icon: '⏳', label: 'Oczekujące', value: stats.value.pending, bg: '#FFFBEB' },
  { icon: '💰', label: 'Przychód (zł)', value: Number(stats.value.revenue).toFixed(2), bg: '#EFF6FF' },
])

function statusLabel(s) {
  return { pending: 'Oczekuje', confirmed: 'Potwierdzona', cancelled: 'Anulowana', completed: 'Zakończona' }[s] || s
}

function formatDate(d) {
  return new Date(d).toLocaleDateString('pl-PL', { day: 'numeric', month: 'short' })
}

onMounted(async () => {
  const { data } = await api.get('/admin/stats')
  stats.value = data
})
</script>

<style scoped>
.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 28px;
}

.stat-card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 16px;
}

.stat-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  flex-shrink: 0;
}

.stat-val {
  font-size: 24px;
  font-weight: 700;
  font-family: 'Playfair Display', serif;
}

.stat-label {
  font-size: 13px;
  color: var(--muted);
}

.dash-grid {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 20px;
}

.card-title {
  font-size: 16px;
  font-weight: 600;
  margin-bottom: 16px;
}

.mini-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

.mini-table th {
  text-align: left;
  padding: 8px 0;
  border-bottom: 2px solid var(--border);
  font-size: 12px;
  font-weight: 500;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.mini-table td {
  padding: 10px 0;
  border-bottom: 1px solid var(--border);
}

.mini-table tr:last-child td {
  border-bottom: none;
}

.pop-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.pop-item {
  display: flex;
  align-items: center;
  gap: 12px;
}

.pop-rank {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: var(--gray);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 600;
  flex-shrink: 0;
}

.pop-name {
  flex: 1;
  font-size: 14px;
}

.pop-count {
  font-size: 13px;
  color: var(--muted);
}

@media (max-width: 900px) {
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .dash-grid {
    grid-template-columns: 1fr;
  }
}
</style>
