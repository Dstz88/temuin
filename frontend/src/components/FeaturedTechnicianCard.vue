<script setup>
import { BadgeCheck, MapPin, Star } from '@lucide/vue'

defineProps({
  technician: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <article class="technician-card">
    <div class="technician-photo-wrap">
      <img
        class="technician-photo"
        :src="technician.image"
        :alt="`Contoh foto profil ${technician.name}`"
        loading="lazy"
      />
      <span class="sample-badge">Profil contoh</span>
    </div>
    <div class="technician-content">
      <div class="technician-name-row">
        <h3>{{ technician.name }}</h3>
        <BadgeCheck
          class="verified-icon"
          :size="17"
          aria-label="Contoh status verifikasi"
        />
      </div>
      <p class="technician-specialty">{{ technician.specialty }}</p>
      <div class="technician-meta">
        <span><MapPin :size="14" />{{ technician.area }}</span>
        <span class="rating"><Star :size="14" fill="currentColor" />{{ technician.rating }}</span>
      </div>
      <div class="technician-price">
        <span>Estimasi jasa mulai</span>
        <strong>{{ technician.price }}</strong>
      </div>
    </div>
  </article>
</template>

<style scoped>
.technician-card {
  overflow: hidden;
  border: 1px solid var(--color-border);
  border-radius: 18px;
  background: #fff;
  transition:
    transform 180ms ease,
    box-shadow 180ms ease;
}

.technician-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-card);
}

.technician-photo-wrap {
  position: relative;
  overflow: hidden;
  height: 218px;
  background: #eef2f6;
}

.technician-photo {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center 38%;
}

.sample-badge {
  position: absolute;
  top: 13px;
  left: 13px;
  border: 1px solid rgb(255 255 255 / 75%);
  border-radius: 999px;
  padding: 6px 9px;
  color: #344054;
  font-size: 10px;
  font-weight: 700;
  background: rgb(255 255 255 / 92%);
}

.technician-content {
  padding: 17px 17px 16px;
}

.technician-name-row {
  display: flex;
  align-items: center;
  gap: 5px;
}

.technician-name-row h3 {
  overflow: hidden;
  margin: 0;
  color: var(--color-ink);
  font-family: var(--font-heading);
  font-size: 15px;
  font-weight: 800;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.verified-icon {
  flex: 0 0 auto;
  color: #2874e8;
}

.technician-specialty {
  margin: 5px 0 13px;
  color: var(--color-muted);
  font-size: 12px;
}

.technician-meta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  color: #667085;
  font-size: 11px;
}

.technician-meta span {
  display: inline-flex;
  align-items: center;
  gap: 5px;
}

.rating {
  color: #b7791f;
  font-weight: 700;
}

.technician-price {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  border-top: 1px solid #f2f4f7;
  margin-top: 14px;
  padding-top: 13px;
}

.technician-price span {
  color: var(--color-muted);
  font-size: 11px;
}

.technician-price strong {
  color: var(--color-ink);
  font-size: 13px;
}
</style>
