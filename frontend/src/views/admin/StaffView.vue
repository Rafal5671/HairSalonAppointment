<template>
  <div>
    <div class="page-header">
      <div>
        <h1 class="section-title">Pracownicy</h1>
        <p class="section-sub">Zespół salonu</p>
      </div>
      <button class="btn btn-primary" @click="openForm()">+ Dodaj pracownika</button>
    </div>

    <div class="staff-grid">
      <div class="staff-card card" v-for="s in staff" :key="s.id">
        <div class="sc-avatar">{{ s.name[0] }}</div>
        <div class="sc-name">{{ s.name }}</div>
        <div class="sc-bio">{{ s.bio }}</div>
        <div class="sc-actions">
          <button class="btn btn-ghost btn-sm" @click="openForm(s)">Edytuj</button>
          <button class="btn btn-ghost btn-sm" style="color:var(--danger)" @click="remove(s.id)">Usuń</button>
        </div>
      </div>
    </div>

    <div v-if="showForm" class="modal-bg" @click.self="showForm = false">
      <div class="modal-box card">
        <h3 style="margin-bottom:20px">{{ editing ? 'Edytuj pracownika' : 'Nowy pracownik' }}</h3>
        <div class="form-group">
          <label>Imię i nazwisko</label>
          <input v-model="form.name" placeholder="np. Karolina Wiśniewska" />
        </div>
        <div class="form-group">
          <label>Bio</label>
          <textarea v-model="form.bio" rows="3" placeholder="Kilka słów o pracowniku..." />
        </div>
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

const staff = ref([])
const showForm = ref(false)
const editing = ref(null)
const saving = ref(false)
const form = ref({ name: '', bio: '' })

function openForm(s = null) {
  editing.value = s
  form.value = s ? { name: s.name, bio: s.bio } : { name: '', bio: '' }
  showForm.value = true
}

async function save() {
  saving.value = true
  try {
    if (editing.value) {
      await api.put(`/staff/${editing.value.id}`, form.value)
    } else {
      await api.post('/staff', form.value)
    }
    showForm.value = false
    await load()
  } catch { }
  saving.value = false
}

async function remove(id) {
  if (!confirm('Usunąć pracownika?')) return
  await api.delete(`/staff/${id}`)
  await load()
}

async function load() {
  const { data } = await api.get('/staff')
  staff.value = data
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

.staff-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.staff-card {
  text-align: center;
}

.sc-avatar {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background: var(--rose);
  color: #fff;
  font-size: 28px;
  font-family: 'Playfair Display', serif;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 12px;
}

.sc-name {
  font-weight: 600;
  font-size: 16px;
  margin-bottom: 6px;
}

.sc-bio {
  font-size: 13px;
  color: var(--muted);
  margin-bottom: 16px;
}

.sc-actions {
  display: flex;
  gap: 8px;
  justify-content: center;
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
  max-width: 420px;
}
</style>
