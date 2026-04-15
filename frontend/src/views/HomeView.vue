<template>
  <div>
    <section class="hero">
      <div class="hero-inner">
        <div class="hero-text">
          <p class="hero-label">Salon urody w Twoim mieście</p>
          <h1>Piękno<br>na wyciągnięcie ręki</h1>
          <p class="hero-desc">Zarezerwuj wizytę online w kilka sekund. Wybierz usługę, stylistę i termin — bez
            telefonów, bez czekania.</p>
          <div class="hero-actions">
            <RouterLink to="/book" class="btn btn-primary">Umów wizytę</RouterLink>
            <RouterLink to="/register" class="btn btn-secondary">Załóż konto</RouterLink>
          </div>
        </div>
        <div class="hero-visual">
          <div class="hero-card">
            <div class="hc-top">
              <span class="hc-dot confirmed"></span>
              <span class="hc-label">Wizyta potwierdzona</span>
            </div>
            <div class="hc-service">Strzyżenie damskie</div>
            <div class="hc-detail">
              <span>📅 Jutro, 10:00</span>
              <span>👩 Karolina W.</span>
            </div>
            <div class="hc-price">120 zł</div>
          </div>
        </div>
      </div>
    </section>

    <section class="features page">
      <h2 class="section-title" style="text-align:center">Dlaczego my?</h2>
      <p class="section-sub" style="text-align:center">Rezerwuj wygodnie, przychodź zrelaksowana</p>
      <div class="feature-grid">
        <div class="feature-card" v-for="f in features" :key="f.title">
          <div class="feature-icon">{{ f.icon }}</div>
          <h3>{{ f.title }}</h3>
          <p>{{ f.desc }}</p>
        </div>
      </div>
    </section>

    <section class="services-preview page">
      <h2 class="section-title">Nasze usługi</h2>
      <p class="section-sub">Profesjonalna pielęgnacja od najlepszych specjalistów</p>
      <div class="services-grid" v-if="services.length">
        <div class="service-card card" v-for="s in services" :key="s.id">
          <div class="sc-name">{{ s.name }}</div>
          <div class="sc-desc">{{ s.description }}</div>
          <div class="sc-footer">
            <span class="sc-duration">⏱ {{ s.duration_min }} min</span>
            <span class="sc-price">{{ s.price }} zł</span>
          </div>
        </div>
      </div>
      <div class="cta-center">
        <RouterLink to="/book" class="btn btn-primary">Zarezerwuj teraz</RouterLink>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/api/client'

const services = ref([])
const features = [
  { icon: '🗓️', title: 'Rezerwacja 24/7', desc: 'Umawiaj wizyty o każdej porze dnia i nocy, bez dzwonienia.' },
  { icon: '💆', title: 'Eksperci urody', desc: 'Nasz zespół to pasjonaci z wieloletnim doświadczeniem.' },
  { icon: '✅', title: 'Potwierdzenie online', desc: 'Natychmiastowe potwierdzenie i dostęp do historii wizyt.' },
]

onMounted(async () => {
  try {
    const { data } = await api.get('/services')
    services.value = data.slice(0, 6)
  } catch { }
})
</script>

<style scoped>
.hero {
  background: var(--brown);
  color: var(--white);
  padding: 80px 24px;
}

.hero-inner {
  max-width: 1100px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: center;
}

.hero-label {
  font-size: 13px;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 16px;
}

h1 {
  font-size: 52px;
  line-height: 1.15;
  margin-bottom: 20px;
  color: var(--cream);
}

.hero-desc {
  color: #B8A99A;
  font-size: 16px;
  margin-bottom: 32px;
  max-width: 440px;
}

.hero-actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.hero-card {
  background: var(--cream);
  color: var(--text);
  border-radius: 20px;
  padding: 28px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  max-width: 300px;
  margin-left: auto;
}

.hc-top {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 20px;
}

.hc-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.hc-dot.confirmed {
  background: var(--success);
}

.hc-label {
  font-size: 12px;
  font-weight: 500;
  color: var(--success);
}

.hc-service {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 600;
  margin-bottom: 12px;
}

.hc-detail {
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-size: 14px;
  color: var(--muted);
  margin-bottom: 20px;
}

.hc-price {
  font-size: 28px;
  font-weight: 600;
  color: var(--rose);
  font-family: 'Playfair Display', serif;
}

.feature-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

.feature-card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 28px;
  text-align: center;
}

.feature-icon {
  font-size: 32px;
  margin-bottom: 14px;
}

.feature-card h3 {
  font-size: 17px;
  margin-bottom: 8px;
}

.feature-card p {
  font-size: 14px;
  color: var(--muted);
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 32px;
}

.service-card {
  display: flex;
  flex-direction: column;
}

.sc-name {
  font-family: 'Playfair Display', serif;
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 8px;
}

.sc-desc {
  font-size: 14px;
  color: var(--muted);
  flex: 1;
  margin-bottom: 16px;
}

.sc-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.sc-duration {
  font-size: 13px;
  color: var(--muted);
}

.sc-price {
  font-size: 18px;
  font-weight: 600;
  color: var(--rose);
}

.cta-center {
  text-align: center;
}

@media (max-width: 768px) {
  .hero-inner {
    grid-template-columns: 1fr;
  }

  .hero-visual {
    display: none;
  }

  .feature-grid,
  .services-grid {
    grid-template-columns: 1fr;
  }

  h1 {
    font-size: 36px;
  }
}
</style>
