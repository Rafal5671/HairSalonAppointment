<template>
  <div>
    <h1 class="section-title">Klienci</h1>
    <p class="section-sub">Wszyscy zarejestrowani użytkownicy</p>

    <div class="toolbar">
      <input v-model="search" placeholder="Szukaj klienta..." style="max-width:300px" />
    </div>

    <div class="table-wrap card" style="padding:0">
      <table class="data-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Imię i nazwisko</th>
            <th>E-mail</th>
            <th>Telefon</th>
            <th>Rola</th>
            <th>Wizyty</th>
            <th>Od kiedy</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="u in filtered" :key="u.id">
            <td class="muted">{{ u.id }}</td>
            <td><strong>{{ u.name }}</strong></td>
            <td class="muted">{{ u.email }}</td>
            <td class="muted">{{ u.phone || '—' }}</td>
            <td>
              <span :class="['badge', u.role === 'admin' ? 'badge-confirmed' : 'badge-pending']">
                {{ u.role === 'admin' ? 'Admin' : 'Klient' }}
              </span>
            </td>
            <td>{{ u.bookings_count }}</td>
            <td class="muted">{{ formatDate(u.created_at) }}</td>
          </tr>
          <tr v-if="!filtered.length">
            <td colspan="7" style="text-align:center; color:var(--muted); padding:40px">Brak wyników</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/api/client'

const users = ref([])
const search = ref('')

const filtered = computed(() =>
  users.value.filter(u =>
    !search.value ||
    u.name?.toLowerCase().includes(search.value.toLowerCase()) ||
    u.email?.toLowerCase().includes(search.value.toLowerCase())
  )
)

function formatDate(d) {
  return new Date(d).toLocaleDateString('pl-PL', { day: 'numeric', month: 'short', year: 'numeric' })
}

onMounted(async () => {
  const { data } = await api.get('/admin/users')
  users.value = data
})
</script>

<style scoped>
.toolbar {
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

.muted {
  color: var(--muted);
}
</style>
