<template>
  <div class="page">
    <h1 class="section-title">Umów wizytę</h1>
    <p class="section-sub">Wypełnij poniższe kroki, aby zarezerwować termin</p>

    <!-- Steps indicator -->
    <div class="steps">
      <div v-for="(s, i) in steps" :key="i" :class="['step', { active: step === i, done: step > i }]">
        <div class="step-num">{{ step > i ? '✓' : i + 1 }}</div>
        <span>{{ s }}</span>
      </div>
    </div>

    <!-- Step 1: Wybór usługi -->
    <div v-if="step === 0" class="step-content">
      <h3 class="step-title">Wybierz usługę</h3>
      <div class="services-grid" v-if="services.length">
        <div v-for="s in services" :key="s.id" :class="['svc-card', { selected: booking.service?.id === s.id }]"
          @click="selectService(s)">
          <div class="svc-name">{{ s.name }}</div>
          <div class="svc-desc">{{ s.description }}</div>
          <div class="svc-meta">
            <span>⏱ {{ s.duration_min }} min</span>
            <span class="svc-price">{{ s.price }} zł</span>
          </div>
        </div>
      </div>
      <div v-else class="loading">Ładowanie usług...</div>
    </div>

    <!-- Step 2: Wybór pracownika -->
    <div v-if="step === 1" class="step-content">
      <h3 class="step-title">Wybierz stylistę</h3>
      <div class="staff-grid">
        <div v-for="s in staff" :key="s.id" :class="['staff-card', { selected: booking.staff?.id === s.id }]"
          @click="booking.staff = s">
          <div class="staff-avatar">{{ s.name[0] }}</div>
          <div class="staff-name">{{ s.name }}</div>
          <div class="staff-bio">{{ s.bio }}</div>
        </div>
      </div>
    </div>

    <!-- Step 3: Data i godzina -->
    <div v-if="step === 2" class="step-content">
      <h3 class="step-title">Wybierz datę i godzinę</h3>
      <div class="date-row">
        <div class="form-group">
          <label>Data wizyty</label>
          <input type="date" v-model="booking.date" :min="minDate" @change="loadSlots" />
        </div>
      </div>
      <div v-if="booking.date">
        <div v-if="loadingSlots" class="loading">Sprawdzam dostępne terminy...</div>
        <div v-else-if="slots.length === 0" class="no-slots">
          Brak dostępnych terminów w tym dniu. Wybierz inną datę.
        </div>
        <div v-else>
          <label>Dostępne godziny</label>
          <div class="slots-grid">
            <button v-for="slot in slots" :key="slot.start"
              :class="['slot-btn', { selected: booking.time === slot.start }]" @click="booking.time = slot.start">
              {{ slot.start }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Step 4: Podsumowanie -->
    <div v-if="step === 3" class="step-content">
      <h3 class="step-title">Podsumowanie</h3>
      <div class="summary card">
        <div class="summary-row">
          <span>Usługa</span>
          <strong>{{ booking.service?.name }}</strong>
        </div>
        <div class="summary-row">
          <span>Stylistka</span>
          <strong>{{ booking.staff?.name }}</strong>
        </div>
        <div class="summary-row">
          <span>Data</span>
          <strong>{{ formatDate(booking.date) }}</strong>
        </div>
        <div class="summary-row">
          <span>Godzina</span>
          <strong>{{ booking.time }}</strong>
        </div>
        <div class="summary-row">
          <span>Czas trwania</span>
          <strong>{{ booking.service?.duration_min }} min</strong>
        </div>
        <div class="summary-row total">
          <span>Cena</span>
          <strong>{{ booking.service?.price }} zł</strong>
        </div>
      </div>
      <div class="form-group" style="margin-top:20px">
        <label>Uwagi (opcjonalnie)</label>
        <textarea v-model="booking.notes" rows="3" placeholder="Np. alergie, preferencje..." />
      </div>
      <div v-if="bookingError" class="alert-error">{{ bookingError }}</div>
    </div>

    <!-- Navigation -->
    <div class="step-nav">
      <button v-if="step > 0" class="btn btn-secondary" @click="step--">← Wróć</button>
      <div></div>
      <button v-if="step < 3" class="btn btn-primary" @click="nextStep" :disabled="!canNext">
        Dalej →
      </button>
      <button v-if="step === 3" class="btn btn-primary" @click="confirmBooking" :disabled="submitting">
        {{ submitting ? 'Rezerwowanie...' : 'Potwierdź rezerwację ✓' }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/client'

const router = useRouter()
const step = ref(0)
const steps = ['Usługa', 'Stylistka', 'Termin', 'Potwierdzenie']
const services = ref([])
const staff = ref([])
const slots = ref([])
const loadingSlots = ref(false)
const submitting = ref(false)
const bookingError = ref('')

const booking = ref({
  service: null,
  staff: null,
  date: '',
  time: '',
  notes: ''
})

const minDate = computed(() => new Date().toISOString().split('T')[0])

const canNext = computed(() => {
  if (step.value === 0) return !!booking.value.service
  if (step.value === 1) return !!booking.value.staff
  if (step.value === 2) return !!booking.value.date && !!booking.value.time
  return true
})

function selectService(s) {
  booking.value.service = s
  booking.value.time = ''
  slots.value = []
}

function nextStep() {
  if (canNext.value) step.value++
}

async function loadSlots() {
  if (!booking.value.date || !booking.value.staff || !booking.value.service) return
  loadingSlots.value = true
  booking.value.time = ''
  slots.value = []
  try {
    const { data } = await api.get('/slots', {
      params: {
        staff_id: booking.value.staff.id,
        service_id: booking.value.service.id,
        date: booking.value.date
      }
    })
    slots.value = data
  } catch { }
  loadingSlots.value = false
}

async function confirmBooking() {
  submitting.value = true
  bookingError.value = ''
  try {
    await api.post('/bookings', {
      service_id: booking.value.service.id,
      staff_id: booking.value.staff.id,
      date: booking.value.date,
      start_time: booking.value.time,
      notes: booking.value.notes
    })
    router.push('/my-bookings')
  } catch (e) {
    bookingError.value = e.response?.data?.error || 'Błąd podczas rezerwacji'
  }
  submitting.value = false
}

function formatDate(d) {
  if (!d) return ''
  return new Date(d).toLocaleDateString('pl-PL', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
}

onMounted(async () => {
  const [svc, stf] = await Promise.all([
    api.get('/services'),
    api.get('/staff')
  ])
  services.value = svc.data
  staff.value = stf.data
})
</script>

<style scoped>
.steps {
  display: flex;
  gap: 0;
  margin-bottom: 40px;
  background: var(--white);
  border-radius: var(--radius);
  border: 1px solid var(--border);
  overflow: hidden;
}

.step {
  flex: 1;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 16px 20px;
  font-size: 14px;
  color: var(--muted);
  font-weight: 500;
  border-right: 1px solid var(--border);
}

.step:last-child {
  border-right: none;
}

.step.active {
  color: var(--rose);
  background: #FFF5F4;
}

.step.done {
  color: var(--success);
}

.step-num {
  width: 26px;
  height: 26px;
  border-radius: 50%;
  background: var(--gray);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  font-weight: 600;
  flex-shrink: 0;
}

.step.active .step-num {
  background: var(--rose);
  color: #fff;
}

.step.done .step-num {
  background: var(--success);
  color: #fff;
}

.step-title {
  font-size: 20px;
  margin-bottom: 24px;
}

.step-content {
  min-height: 300px;
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.svc-card {
  border: 2px solid var(--border);
  border-radius: var(--radius);
  padding: 20px;
  cursor: pointer;
  transition: all 0.2s;
  background: var(--white);
}

.svc-card:hover {
  border-color: var(--rose-dk);
}

.svc-card.selected {
  border-color: var(--rose);
  background: #FFF5F4;
}

.svc-name {
  font-family: 'Playfair Display', serif;
  font-size: 17px;
  font-weight: 600;
  margin-bottom: 6px;
}

.svc-desc {
  font-size: 13px;
  color: var(--muted);
  margin-bottom: 14px;
}

.svc-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 13px;
  color: var(--muted);
}

.svc-price {
  font-size: 16px;
  font-weight: 600;
  color: var(--rose);
}

.staff-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.staff-card {
  border: 2px solid var(--border);
  border-radius: var(--radius);
  padding: 24px;
  cursor: pointer;
  transition: all 0.2s;
  background: var(--white);
  text-align: center;
}

.staff-card:hover {
  border-color: var(--rose-dk);
}

.staff-card.selected {
  border-color: var(--rose);
  background: #FFF5F4;
}

.staff-avatar {
  width: 56px;
  height: 56px;
  border-radius: 50%;
  background: var(--rose);
  color: #fff;
  font-size: 24px;
  font-family: 'Playfair Display', serif;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 12px;
}

.staff-name {
  font-weight: 600;
  margin-bottom: 6px;
}

.staff-bio {
  font-size: 13px;
  color: var(--muted);
}

.date-row {
  margin-bottom: 24px;
  max-width: 280px;
}

.slots-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 10px;
}

.slot-btn {
  padding: 10px 18px;
  border-radius: 8px;
  border: 1.5px solid var(--border);
  background: var(--white);
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.15s;
}

.slot-btn:hover {
  border-color: var(--rose);
  color: var(--rose);
}

.slot-btn.selected {
  background: var(--rose);
  color: #fff;
  border-color: var(--rose);
}

.no-slots {
  color: var(--muted);
  font-size: 14px;
  padding: 20px 0;
}

.summary .summary-row {
  display: flex;
  justify-content: space-between;
  padding: 12px 0;
  border-bottom: 1px solid var(--border);
  font-size: 15px;
}

.summary .summary-row:last-child {
  border-bottom: none;
}

.summary .total strong {
  font-size: 20px;
  color: var(--rose);
}

.summary .total span {
  font-weight: 500;
}

.step-nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 36px;
  padding-top: 24px;
  border-top: 1px solid var(--border);
}

.alert-error {
  background: #FEE2E2;
  color: #991B1B;
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 14px;
}

.loading {
  color: var(--muted);
  font-size: 14px;
  padding: 20px 0;
}

@media (max-width: 768px) {
  .steps {
    display: none;
  }

  .services-grid,
  .staff-grid {
    grid-template-columns: 1fr;
  }
}
</style>
