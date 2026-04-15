<template>
  <div>
    <div class="page-header">
      <div>
        <h1 class="section-title">Usługi</h1>
        <p class="section-sub">Zarządzaj ofertą salonu</p>
      </div>
      <button class="btn btn-primary" @click="openForm()">+ Dodaj usługę</button>
    </div>

    <div class="table-wrap card" style="padding:0">
      <table class="data-table">
        <thead>
          <tr>
            <th>Nazwa</th>
            <th>Opis</th>
            <th>Czas</th>
            <th>Cena</th>
            <th>Status</th>
            <th>Akcje</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="s in services" :key="s.id">
            <td><strong>{{ s.name }}</strong></td>
            <td style="max-width:260px; color:var(--muted); font-size:13px">{{ s.description }}</td>
            <td>{{ s.duration_min }} min</td>
            <td><strong>{{ s.price }} zł</strong></td>
            <td>
              <span :class="['badge', s.active ? 'badge-confirmed' : 'badge-cancelled']">
                {{ s.active ? 'Aktywna' : 'Nieaktywna' }}
              </span>
            </td>
            <td>
              <div style="display:flex; gap:8px">
                <button class="btn btn-ghost btn-sm" @click="openForm(s)">Edytuj</button>
                <button class="btn btn-ghost btn-sm" style="color:var(--danger)" @click="remove(s.id)">Usuń</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showForm" class="modal-bg" @click.self="showForm = false">
      <div class="modal-box card">
        <h3 style="margin-bottom:20px">{{ editing ? 'Edytuj usługę' : 'Nowa usługa' }}</h3>
        <div class="form-group">
          <label>Nazwa</label>
          <input v-model="form.name" placeholder="np. Strzyżenie damskie" />
        </div>
        <div class="form-group">
          <label>Opis</label>
          <textarea v-model="form.description" rows="2" />
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px">
          <div class="form-group">
            <label>Czas trwania (min)</label>
            <input v-model.number="form.duration_min" type="number" min="15" step="15" />
          </div>
          <div class="form-group">
            <label>Cena (zł)</label>
            <input v-model.number="form.price" type="number" min="0" step="1" />
          </div>
        </div>
        <div v-if="formError" class="alert-error">{{ formError }}</div>
        <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:8px">
          <button class="btn btn-secondary" @click="showForm = false">Anuluj</button>
          <button class="btn btn-primary" @click="save" :disabled="saving">{{ saving ? 'Zapisywanie...' : 'Zapisz'
            }}</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api/client'

const services = ref([])
const showForm = ref(false)
const editing = ref(null)
const saving = ref(false)
const formError = ref('')
const form = ref({ name: '', description: '', duration_min: 60, price: 0 })

function openForm(s = null) {
  editing.value = s
  formError.value = ''
  form.value = s
    ? { name: s.name, description: s.description, duration_min: s.duration_min, price: s.price }
    : { name: '', description: '', duration_min: 60, price: 0 }
  showForm.value = true
}

async function save() {
  saving.value = true
  formError.value = ''
  try {
    if (editing.value) {
      await api.put(`/services/${editing.value.id}`, form.value)
    } else {
      await api.post('/services', form.value)
    }
    showForm.value = false
    await load()
  } catch (e) {
    formError.value = e.response?.data?.error || 'Błąd zapisu'
  }
  saving.value = false
}

async function remove(id) {
  if (!confirm('Usunąć tę usługę?')) return
  await api.delete(`/services/${id}`)
  await load()
}

async function load() {
  const { data } = await api.get('/services')
  services.value = data
}

onMounted(load)
</script>

<style scoped>
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 24px;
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

.modal-bg {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 200;
}

.modal-box {
  width: 100%;
  max-width: 480px;
}

.alert-error {
  background: #FEE2E2;
  color: #991B1B;
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 14px;
}
</style>
