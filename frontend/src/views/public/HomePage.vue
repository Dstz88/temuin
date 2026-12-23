<script setup>
import { computed, ref } from 'vue'
import {
  ArrowRight,
  Check,
  Clock3,
  Fan,
  MapPin,
  Search,
  ShieldCheck,
  Tv,
  WashingMachine,
  Wrench,
} from '@lucide/vue'
import AppFooter from '../../components/AppFooter.vue'
import AppHeader from '../../components/AppHeader.vue'
import FeaturedTechnicianCard from '../../components/FeaturedTechnicianCard.vue'
import ServiceCategoryCard from '../../components/ServiceCategoryCard.vue'

const selectedCategory = ref('')
const searchLocation = ref('')
const hasSearched = ref(false)

const categories = [
  {
    title: 'Servis TV',
    description: 'LED, LCD, Smart TV',
    icon: Tv,
  },
  {
    title: 'Servis mesin cuci',
    description: 'Top load & front load',
    icon: WashingMachine,
  },
  {
    title: 'Servis kipas angin',
    description: 'Berdiri, dinding & plafon',
    icon: Fan,
  },
]

const sampleTechnicians = [
  {
    name: 'Andi Pratama',
    specialty: 'Spesialis TV & elektronik rumah',
    area: 'Bandung',
    rating: '4.9',
    price: 'Rp75.000',
    category: 'Servis TV',
    image:
      'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=720&q=85',
  },
  {
    name: 'Budi Santoso',
    specialty: 'Servis mesin cuci panggilan',
    area: 'Jakarta Selatan',
    rating: '4.8',
    price: 'Rp85.000',
    category: 'Servis mesin cuci',
    image:
      'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=720&q=85',
  },
  {
    name: 'Rizky Maulana',
    specialty: 'Perbaikan kipas & elektronik',
    area: 'Surabaya',
    rating: '4.9',
    price: 'Rp65.000',
    category: 'Servis kipas angin',
    image:
      'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=720&q=85',
  },
]

const visibleTechnicians = computed(() => {
  const category = selectedCategory.value
  const location = searchLocation.value.trim().toLocaleLowerCase('id')

  return sampleTechnicians.filter((technician) => {
    const matchesCategory = !category || technician.category === category
    const matchesLocation =
      !location || technician.area.toLocaleLowerCase('id').includes(location)

    return matchesCategory && matchesLocation
  })
})

function searchTechnicians() {
  hasSearched.value = true
  document.getElementById('technicians')?.scrollIntoView({ behavior: 'smooth' })
}

function selectCategory(category) {
  selectedCategory.value = category
  searchTechnicians()
}

function resetSearch() {
  selectedCategory.value = ''
  searchLocation.value = ''
  hasSearched.value = false
}
</script>

<template>
  <div id="top">
    <AppHeader />

    <main>
      <section class="hero-section" aria-labelledby="hero-title">
        <div class="hero-inner page-container">
          <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-dot"></span> SERVIS ELEKTRONIK, LEBIH MUDAH</p>
            <h1 id="hero-title">
              Perangkat bermasalah?
              <span>Teknisi tepercaya siap membantu.</span>
            </h1>
            <p class="hero-description">
              Temukan teknisi servis panggilan untuk perangkat rumah Anda. Lihat layanan dan
              estimasi biaya dengan lebih jelas.
            </p>
            <a class="button button-primary hero-link" href="#search">
              Temukan teknisi
              <ArrowRight :size="17" />
            </a>
            <div class="hero-assurance">
              <span><ShieldCheck :size="16" /> Profil lebih tepercaya</span>
              <span><Check :size="16" /> Estimasi di awal</span>
            </div>
          </div>

          <div class="hero-visual">
            <img
              class="hero-image"
              src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=88"
              alt="Teknisi sedang memeriksa perangkat elektronik"
              fetchpriority="high"
            />
            <div class="hero-image-shade"></div>
            <div class="hero-note">
              <span class="hero-note-icon"><Wrench :size="18" /></span>
              <span>
                <strong>Servis langsung di rumah</strong>
                <small>Praktis, tanpa repot bawa perangkat</small>
              </span>
            </div>
            <div class="hero-photo-caption">Solusi servis yang terasa lebih dekat.</div>
          </div>
        </div>

        <form id="search" class="search-panel" @submit.prevent="searchTechnicians">
          <label class="search-field category-field">
            <span class="field-label">Perangkat</span>
            <span class="field-control">
              <Wrench :size="18" aria-hidden="true" />
              <select v-model="selectedCategory" aria-label="Pilih kategori perangkat">
                <option value="">Semua kategori</option>
                <option v-for="category in categories" :key="category.title" :value="category.title">
                  {{ category.title }}
                </option>
              </select>
            </span>
          </label>
          <span class="search-divider" aria-hidden="true"></span>
          <label class="search-field location-field">
            <span class="field-label">Lokasi</span>
            <span class="field-control">
              <MapPin :size="18" aria-hidden="true" />
              <input
                v-model="searchLocation"
                type="search"
                placeholder="Masukkan kota"
                autocomplete="address-level2"
              />
            </span>
          </label>
          <button class="button button-dark search-button" type="submit">
            <Search :size="17" />
            Cari teknisi
          </button>
        </form>
      </section>

      <section id="categories" class="section categories-section" aria-labelledby="categories-title">
        <div class="page-container">
          <div class="section-heading">
            <div>
              <p class="eyebrow">LAYANAN KAMI</p>
              <h2 id="categories-title">Bantuan untuk perangkat rumah</h2>
            </div>
            <p>Pilih jenis perangkat untuk menemukan layanan yang sesuai.</p>
          </div>
          <div class="category-grid">
            <ServiceCategoryCard
              v-for="category in categories"
              :key="category.title"
              v-bind="category"
              @select="selectCategory"
            />
          </div>
        </div>
      </section>

      <section id="technicians" class="section technicians-section" aria-labelledby="technicians-title">
        <div class="page-container">
          <div class="section-heading technician-heading">
            <div>
              <p class="eyebrow">PILIHAN TEKNISI</p>
              <h2 id="technicians-title">
                {{ hasSearched ? 'Teknisi yang cocok untuk Anda' : 'Kenali teknisi pilihan' }}
              </h2>
              <p v-if="hasSearched" class="search-disclaimer">
                Hasil pencarian dari data contoh. Profil, lokasi, rating, dan harga bukan data aktual.
              </p>
              <p v-else class="search-disclaimer">
                Contoh tampilan profil. Data ini bukan berasal dari database teknisi.
              </p>
            </div>
            <button
              v-if="hasSearched"
              class="text-button"
              type="button"
              @click="resetSearch"
            >
              Reset pencarian
            </button>
          </div>
          <div v-if="visibleTechnicians.length" class="technician-grid">
            <FeaturedTechnicianCard
              v-for="technician in visibleTechnicians"
              :key="technician.name"
              :technician="technician"
            />
          </div>
          <div v-else class="empty-state" role="status">
            <span class="empty-icon"><Search :size="22" /></span>
            <h3>Belum ada contoh teknisi yang cocok</h3>
            <p>Coba ubah kategori atau nama kota pencarian.</p>
            <button class="text-button" type="button" @click="resetSearch">Hapus filter</button>
          </div>
        </div>
      </section>

      <section id="how-it-works" class="section how-section" aria-labelledby="how-title">
        <div class="page-container">
          <div class="section-heading centered-heading">
            <p class="eyebrow">TIGA LANGKAH MUDAH</p>
            <h2 id="how-title">Servis tanpa banyak langkah</h2>
            <p>Alur sederhana untuk membantu Anda mendapatkan layanan yang dibutuhkan.</p>
          </div>
          <div class="steps-grid">
            <article class="step-card">
              <span class="step-number">01</span>
              <span class="step-icon"><Search :size="21" /></span>
              <h3>Cari layanan</h3>
              <p>Pilih kategori perangkat dan temukan teknisi di area Anda.</p>
            </article>
            <article class="step-card">
              <span class="step-number">02</span>
              <span class="step-icon"><ShieldCheck :size="21" /></span>
              <h3>Kenali teknisi</h3>
              <p>Bandingkan profil, layanan, dan estimasi biaya sebelum memilih.</p>
            </article>
            <article class="step-card">
              <span class="step-number">03</span>
              <span class="step-icon"><Clock3 :size="21" /></span>
              <h3>Tentukan jadwal</h3>
              <p>Atur waktu kunjungan yang sesuai untuk servis di rumah.</p>
            </article>
          </div>
        </div>
      </section>

      <section class="benefits-section" aria-labelledby="benefits-title">
        <div class="page-container benefits-inner">
          <div class="benefits-copy">
            <p class="eyebrow">LEBIH NYAMAN, LEBIH JELAS</p>
            <h2 id="benefits-title">Urusan servis jadi lebih tenang.</h2>
            <p>
              Informasi yang jelas membantu Anda memilih layanan dengan percaya diri, dari pencarian
              sampai teknisi datang.
            </p>
          </div>
          <ul class="benefit-list">
            <li><span><Check :size="17" /></span> Informasi layanan mudah dibandingkan</li>
            <li><span><Check :size="17" /></span> Estimasi biaya terlihat sebelum memesan</li>
            <li><span><Check :size="17" /></span> Servis panggilan sesuai kebutuhan rumah</li>
          </ul>
        </div>
      </section>

      <section id="join-technician" class="cta-section" aria-labelledby="cta-title">
        <div class="cta-card page-container">
          <div>
            <p class="eyebrow">MULAI DARI SINI</p>
            <h2 id="cta-title">Siap menemukan teknisi yang tepat?</h2>
            <p>Cari layanan servis elektronik yang Anda butuhkan hari ini.</p>
          </div>
          <a class="button button-light" href="#search">
            Cari teknisi
            <ArrowRight :size="17" />
          </a>
        </div>
      </section>
    </main>

    <AppFooter />
  </div>
</template>

<style scoped>
.page-container {
  width: min(1184px, calc(100% - 64px));
  margin: 0 auto;
}

.hero-section {
  position: relative;
  padding: 52px 0 42px;
  background:
    radial-gradient(ellipse at 75% 15%, rgb(230 239 252 / 74%), transparent 36%),
    #f8fafc;
}

.hero-inner {
  display: grid;
  min-height: 444px;
  align-items: center;
  grid-template-columns: 1.02fr 0.98fr;
  gap: 48px;
  padding-bottom: 31px;
}

.hero-copy {
  max-width: 540px;
  padding: 16px 0 24px;
}

.eyebrow {
  display: flex;
  align-items: center;
  gap: 9px;
  margin: 0 0 17px;
  color: #4672af;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 1.15px;
}

.eyebrow-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: var(--color-accent);
  box-shadow: 0 0 0 4px #dceaff;
}

h1,
h2,
h3,
p {
  margin-top: 0;
}

.hero-copy h1 {
  max-width: 530px;
  margin-bottom: 17px;
  color: var(--color-ink);
  font-family: var(--font-heading);
  font-size: clamp(38px, 4.1vw, 55px);
  font-weight: 800;
  letter-spacing: -2.7px;
  line-height: 1.12;
}

.hero-copy h1 span {
  color: #627087;
}

.hero-description {
  max-width: 455px;
  margin-bottom: 25px;
  color: #667085;
  font-size: 15px;
  line-height: 1.8;
}

.button {
  display: inline-flex;
  min-height: 48px;
  align-items: center;
  justify-content: center;
  gap: 10px;
  border: 0;
  border-radius: 11px;
  padding: 0 19px;
  font-size: 14px;
  font-weight: 700;
  text-decoration: none;
  transition:
    background 160ms ease,
    transform 160ms ease;
}

.button:hover {
  transform: translateY(-1px);
}

.button-primary {
  color: #fff;
  background: var(--color-accent);
}

.button-primary:hover {
  background: #2563eb;
}

.hero-assurance {
  display: flex;
  flex-wrap: wrap;
  gap: 19px;
  margin-top: 27px;
  color: #667085;
  font-size: 12px;
  font-weight: 600;
}

.hero-assurance span {
  display: inline-flex;
  align-items: center;
  gap: 7px;
}

.hero-assurance svg {
  color: #3b82f6;
}

.hero-visual {
  position: relative;
  overflow: hidden;
  height: 402px;
  border-radius: 24px;
  background: #d3dae2;
  box-shadow: 0 24px 60px rgb(16 24 40 / 13%);
}

.hero-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center 42%;
}

.hero-image-shade {
  position: absolute;
  inset: 45% 0 0;
  background: linear-gradient(transparent, rgb(16 24 40 / 44%));
}

.hero-note {
  position: absolute;
  right: 18px;
  bottom: 56px;
  left: 18px;
  display: flex;
  align-items: center;
  gap: 12px;
  border: 1px solid rgb(255 255 255 / 55%);
  border-radius: 14px;
  padding: 13px 15px;
  background: rgb(255 255 255 / 94%);
  box-shadow: 0 12px 26px rgb(16 24 40 / 14%);
  backdrop-filter: blur(10px);
}

.hero-note-icon {
  display: grid;
  width: 40px;
  height: 40px;
  flex: 0 0 auto;
  place-items: center;
  border-radius: 12px;
  color: #2764c5;
  background: #eff6ff;
}

.hero-note strong,
.hero-note small {
  display: block;
}

.hero-note strong {
  color: var(--color-ink);
  font-size: 13px;
}

.hero-note small {
  margin-top: 3px;
  color: var(--color-muted);
  font-size: 11px;
}

.hero-photo-caption {
  position: absolute;
  right: 20px;
  bottom: 18px;
  color: #fff;
  font-size: 10px;
  font-weight: 600;
}

.search-panel {
  position: relative;
  z-index: 1;
  display: grid;
  width: min(930px, calc(100% - 64px));
  min-height: 93px;
  align-items: center;
  grid-template-columns: 1fr 1px 1fr auto;
  gap: 25px;
  margin: 0 auto;
  border: 1px solid #eaecf0;
  border-radius: 17px;
  padding: 15px 17px 15px 23px;
  background: #fff;
  box-shadow: 0 18px 45px rgb(16 24 40 / 9%);
}

.search-field {
  display: grid;
  gap: 7px;
}

.field-label {
  color: #475467;
  font-size: 11px;
  font-weight: 700;
}

.field-control {
  display: flex;
  align-items: center;
  gap: 9px;
  color: #98a2b3;
}

.field-control select,
.field-control input {
  width: 100%;
  min-width: 0;
  border: 0;
  padding: 0;
  color: var(--color-ink);
  font-size: 13px;
  background: transparent;
}

.field-control select:focus-visible,
.field-control input:focus-visible {
  outline: 0;
}

.field-control input::placeholder {
  color: #98a2b3;
}

.search-divider {
  width: 1px;
  height: 39px;
  background: var(--color-border);
}

.button-dark {
  min-height: 49px;
  color: #fff;
  background: var(--color-ink);
}

.button-dark:hover {
  background: #27354a;
}

.search-button {
  min-width: 158px;
}

.section {
  padding: 85px 0;
}

.section-heading {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 24px;
  margin-bottom: 27px;
}

.section-heading .eyebrow {
  margin-bottom: 11px;
}

.section-heading h2,
.benefits-copy h2,
.cta-card h2 {
  margin-bottom: 0;
  color: var(--color-ink);
  font-family: var(--font-heading);
  font-size: clamp(25px, 2.7vw, 34px);
  font-weight: 800;
  letter-spacing: -1.3px;
  line-height: 1.25;
}

.section-heading > p,
.centered-heading > p:last-child {
  max-width: 320px;
  margin-bottom: 3px;
  color: var(--color-muted);
  font-size: 13px;
  line-height: 1.7;
}

.category-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.technicians-section {
  background: #f8fafc;
}

.technician-heading {
  align-items: flex-start;
}

.search-disclaimer {
  margin: 9px 0 0;
  color: #667085;
  font-size: 12px;
}

.technician-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 19px;
}

.text-button {
  border: 0;
  padding: 7px 0;
  color: #2764c5;
  font-size: 13px;
  font-weight: 700;
  background: transparent;
  cursor: pointer;
}

.text-button:hover {
  color: #174a98;
}

.empty-state {
  display: grid;
  min-height: 252px;
  justify-items: center;
  align-content: center;
  border: 1px dashed #d0d5dd;
  border-radius: 18px;
  text-align: center;
  background: #fff;
}

.empty-icon {
  display: grid;
  width: 46px;
  height: 46px;
  place-items: center;
  border-radius: 15px;
  color: #4672af;
  background: #eff6ff;
}

.empty-state h3 {
  margin: 14px 0 5px;
  font-family: var(--font-heading);
  font-size: 16px;
}

.empty-state p {
  margin: 0;
  color: var(--color-muted);
  font-size: 13px;
}

.how-section {
  padding-bottom: 92px;
}

.centered-heading {
  align-items: center;
  flex-direction: column;
  gap: 0;
  margin-bottom: 37px;
  text-align: center;
}

.centered-heading .eyebrow {
  justify-content: center;
}

.centered-heading > p:last-child {
  max-width: 480px;
  margin: 12px 0 0;
}

.steps-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 18px;
}

.step-card {
  position: relative;
  min-height: 210px;
  border: 1px solid var(--color-border);
  border-radius: 17px;
  padding: 24px;
  background: #fff;
}

.step-number {
  position: absolute;
  top: 22px;
  right: 23px;
  color: #d0d5dd;
  font-family: var(--font-heading);
  font-size: 16px;
  font-weight: 800;
}

.step-icon {
  display: grid;
  width: 44px;
  height: 44px;
  place-items: center;
  border-radius: 13px;
  color: #2764c5;
  background: #eff6ff;
}

.step-card h3 {
  margin: 19px 0 7px;
  font-family: var(--font-heading);
  font-size: 15px;
  font-weight: 800;
}

.step-card p {
  max-width: 265px;
  margin: 0;
  color: var(--color-muted);
  font-size: 12px;
  line-height: 1.7;
}

.benefits-section {
  padding: 68px 0;
  background: #f2f4f7;
}

.benefits-inner {
  display: grid;
  align-items: center;
  grid-template-columns: 1fr 0.86fr;
  gap: 80px;
}

.benefits-copy .eyebrow {
  margin-bottom: 13px;
}

.benefits-copy h2 {
  max-width: 480px;
}

.benefits-copy > p:last-child {
  max-width: 460px;
  margin: 14px 0 0;
  color: var(--color-muted);
  font-size: 13px;
  line-height: 1.8;
}

.benefit-list {
  display: grid;
  gap: 17px;
  margin: 0;
  padding: 0;
  list-style: none;
}

.benefit-list li {
  display: flex;
  align-items: center;
  gap: 12px;
  color: #344054;
  font-size: 13px;
  font-weight: 600;
}

.benefit-list li span {
  display: grid;
  width: 27px;
  height: 27px;
  flex: 0 0 auto;
  place-items: center;
  border-radius: 50%;
  color: #2764c5;
  background: #fff;
}

.cta-section {
  padding: 66px 0;
}

.cta-card {
  display: flex;
  min-height: 218px;
  align-items: center;
  justify-content: space-between;
  gap: 28px;
  border-radius: 22px;
  padding: 39px 48px;
  color: #fff;
  background:
    radial-gradient(ellipse at 83% 18%, rgb(67 103 154 / 28%), transparent 42%),
    #101828;
}

.cta-card .eyebrow {
  color: #b5c8e3;
}

.cta-card h2 {
  max-width: 570px;
  color: #fff;
}

.cta-card p:not(.eyebrow) {
  margin: 10px 0 0;
  color: #c2cad5;
  font-size: 13px;
}

.button-light {
  flex: 0 0 auto;
  color: var(--color-ink);
  background: #fff;
}

.button-light:hover {
  background: #eef4fc;
}

@media (max-width: 900px) {
  .hero-inner {
    gap: 28px;
  }

  .hero-visual {
    height: 360px;
  }

  .hero-copy h1 {
    font-size: clamp(36px, 5vw, 47px);
  }

  .benefits-inner {
    gap: 42px;
  }

  .technician-photo-wrap {
    height: 185px;
  }
}

@media (max-width: 720px) {
  .page-container {
    width: min(100% - 40px, 560px);
  }

  .hero-section {
    padding: 37px 0 34px;
  }

  .hero-inner {
    min-height: 0;
    grid-template-columns: 1fr;
    gap: 28px;
    padding-bottom: 24px;
  }

  .hero-copy {
    padding: 4px 0 0;
  }

  .hero-copy h1 {
    max-width: 520px;
    font-size: clamp(37px, 9.5vw, 49px);
    letter-spacing: -2px;
  }

  .hero-description {
    font-size: 14px;
  }

  .hero-visual {
    height: 330px;
    border-radius: 19px;
  }

  .search-panel {
    width: min(100% - 40px, 560px);
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    padding: 18px;
  }

  .search-divider {
    display: none;
  }

  .search-button {
    grid-column: 1 / -1;
  }

  .section {
    padding: 64px 0;
  }

  .section-heading {
    align-items: flex-start;
    flex-direction: column;
    gap: 11px;
  }

  .section-heading > p {
    max-width: 440px;
  }

  .category-grid {
    grid-template-columns: 1fr;
    gap: 11px;
  }

  .category-card {
    min-height: 84px;
  }

  .technician-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
  }

  .technician-photo-wrap {
    height: 185px;
  }

  .steps-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }

  .step-card {
    min-height: 170px;
  }

  .benefits-inner {
    grid-template-columns: 1fr;
    gap: 29px;
  }

  .cta-section {
    padding: 45px 0;
  }

  .cta-card {
    min-height: 0;
    align-items: flex-start;
    flex-direction: column;
    padding: 31px 25px;
  }
}

@media (max-width: 440px) {
  .hero-visual {
    height: 286px;
  }

  .hero-assurance {
    gap: 12px;
    font-size: 11px;
  }

  .search-panel {
    grid-template-columns: 1fr;
    gap: 15px;
  }

  .search-button {
    grid-column: auto;
  }

  .technician-grid {
    grid-template-columns: 1fr;
  }

  .technician-photo-wrap {
    height: 230px;
  }

  .technician-heading {
    gap: 8px;
  }
}

@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    scroll-behavior: auto !important;
    transition-duration: 0.01ms !important;
  }
}
</style>
