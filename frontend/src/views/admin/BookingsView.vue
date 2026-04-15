<template>
  <div>
    <h1 class="section-title">Rezerwacje</h1>
    <p class="section-sub">Zarządzaj wszystkimi wizytami w salonie</p>

    <div class="toolbar">
      <input v-model="search" placeholder="Szukaj klienta lub usługi..." style="max-width:300px" />
      <select v-model="statusFilter" style="max-width:180px">
        <option value="">Wszystkie statusy</option>
        <option value="pending">Oczekujące</option>
        <option value="confirmed">Potwierdzone</option>
        <option value="completed">Zakończone</option>
        <option value="cancelled">Anulowane</option>
      </select>
    </div>

    <div v-if="loading" class="loading">Ładowanie...</div>
    <div v-else class="table-wrap card" style="padding:0">
      <table class="data-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Klient</th>
            <th>Usługa</th>
            <th>Stylistka</th>
            <th>Data i godzina</th>
            <th>Cena</th>
            <th>Status</th>
            <th>Akcje</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="b in filtered" :key="b.id">
            <td class="muted">{{ b.id }}</td>
            <td>
              <div class="client-cell">
                <strong>{{ b.client_name }}</strong>
                <small>{{ b.client_email }}</small>
              </div>
            </td>
            <td>{{ b.service_name }}</td>
            <td>{{ b.staff_name }}</td>
            <td>
              <div class="date-cell">
                <span>{{ formatDate(b.date) }}</span>
                <small>{{ b.start_time?.slice(0, 5) }}</small>
              </div>
            </td>
            <td><strong>{{ b.price }} zł</strong></td>
            <td><span :class="['badge', `badge-${b.status}`]">{{ statusLabel(b.status) }}</span></td>
            <td>
              <select class="status-select" :value="b.status" @change="updateStatus(b.id, $event.target.value)">
                <option value="pending">Oczekuje</option>
                <option value="confirmed">Potwierdź</option>
                <option value="completed">Zakończ</option>
                <option value="cancelled">Anuluj</option>
              </select>
            </td>
          </tr>
          <tr v-if="!filtered.length">
            <td colspan="8" style="text-align:center; color:var(--muted); padding:40px">Brak wyników</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/api/client'

const bookings = ref([])
const loading = ref(true)
const search = ref('')
const statusFilter = ref('')

const filtered = computed(() => {
  return bookings.value.filter(b => {
    const matchSearch = !search.value ||
      b.client_name?.toLowerCase().includes(search.value.toLowerCase()) ||
      b.service_name?.toLowerCase().includes(search.value.toLowerCase())
    const matchStatus = !statusFilter.value || b.status === statusFilter.value
    return matchSearch && matchStatus
  })
})

function statusLabel(s) {
  return { pending: 'Oczekuje', confirmed: 'Potwierdzona', cancelled: 'Anulowana', completed: 'Zakończona' }[s] || s
}

function formatDate(d) {
  return new Date(d).toLocaleDateString('pl-PL', { day: 'numeric', month: 'short', year: 'numeric' })
}

async function updateStatus(id, status) {
  await api.patch(`/bookings/${id}/status`, { status })
  const b = bookings.value.find(x => x.id === id)
  if (b) b.status = status
}

onMounted(async () => {
  const { data } = await api.get('/bookings')
  bookings.value = data
  loading.value = false
})
</script>

<style scoped>
.toolbar {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

.data-table th {
  padding: 12px 16px;
  text-align: left;
  border-bottom: 2px solid var(--border);
  font-size: 12px;
  font-weight: 500;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: 0.5px;
  background: var(--gray);
}

.data-table td {
  padding: 14px 16px;
  border-bottom: 1px solid var(--border);
}

.data-table tbody tr:last-child td {
  border-bottom: none;
}

.data-table tbody tr:hover {
  background: var(--cream);
}

.client-cell,
.date-cell {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.client-cell small,
.date-cell small {
  color: var(--muted);
  font-size: 12px;
}

.muted {
  color: var(--muted);
}

.status-select {
  padding: 6px 10px;
  font-size: 13px;
  width: auto;
  border-color: var(--border);
  border-radius: 6px;
}

.loading {
  color: var(--muted);
  padding: 40px 0;
}
</style>
