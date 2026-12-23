<script setup>
import { ref } from 'vue'
import { Menu, Wrench, X } from '@lucide/vue'

const isMenuOpen = ref(false)
</script>

<template>
  <header class="site-header">
    <div class="header-inner">
      <a class="brand" href="#top" aria-label="TEMUIN, kembali ke beranda">
        <span class="brand-mark" aria-hidden="true">
          <Wrench :size="19" :stroke-width="2.3" />
        </span>
        <span>temuin<span class="brand-period">.</span></span>
      </a>

      <button
        class="menu-toggle"
        type="button"
        :aria-expanded="isMenuOpen"
        aria-controls="primary-navigation"
        :aria-label="isMenuOpen ? 'Tutup menu' : 'Buka menu'"
        @click="isMenuOpen = !isMenuOpen"
      >
        <X v-if="isMenuOpen" :size="21" />
        <Menu v-else :size="21" />
      </button>

      <nav
        id="primary-navigation"
        class="primary-navigation"
        :class="{ 'is-open': isMenuOpen }"
        aria-label="Navigasi utama"
      >
        <a href="#categories" @click="isMenuOpen = false">Layanan</a>
        <a href="#technicians" @click="isMenuOpen = false">Teknisi</a>
        <a href="#how-it-works" @click="isMenuOpen = false">Cara kerja</a>
        <a class="button button-dark nav-cta" href="#search" @click="isMenuOpen = false">
          Cari teknisi
          <span aria-hidden="true">→</span>
        </a>
      </nav>
    </div>
  </header>
</template>

<style scoped>
.site-header {
  position: sticky;
  z-index: 20;
  top: 0;
  border-bottom: 1px solid rgb(234 236 240 / 75%);
  background: rgb(255 255 255 / 92%);
  backdrop-filter: blur(16px);
}

.header-inner {
  display: flex;
  width: min(1184px, calc(100% - 64px));
  height: 76px;
  align-items: center;
  justify-content: space-between;
  margin: 0 auto;
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  color: var(--color-ink);
  font-family: var(--font-heading);
  font-size: 23px;
  font-weight: 800;
  letter-spacing: -1.2px;
  text-decoration: none;
}

.brand-mark {
  display: grid;
  width: 35px;
  height: 35px;
  place-items: center;
  border-radius: 11px;
  color: #fff;
  background: var(--color-ink);
}

.brand-period {
  color: var(--color-accent);
}

.primary-navigation {
  display: flex;
  align-items: center;
  gap: 34px;
}

.primary-navigation > a:not(.button) {
  color: #475467;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  transition: color 160ms ease;
}

.primary-navigation > a:not(.button):hover {
  color: var(--color-accent);
}

.button {
  display: inline-flex;
  min-height: 46px;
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

.button-dark {
  color: #fff;
  background: var(--color-ink);
}

.button-dark:hover {
  background: #27354a;
}

.nav-cta {
  min-height: 43px;
  margin-left: 5px;
}

.menu-toggle {
  display: none;
  width: 42px;
  height: 42px;
  align-items: center;
  justify-content: center;
  border: 1px solid var(--color-border);
  border-radius: 11px;
  background: #fff;
}

@media (max-width: 720px) {
  .header-inner {
    width: min(100% - 40px, 1184px);
    height: 68px;
  }

  .menu-toggle {
    display: inline-flex;
  }

  .primary-navigation {
    position: absolute;
    top: 67px;
    right: 0;
    left: 0;
    display: none;
    align-items: stretch;
    gap: 0;
    border-bottom: 1px solid var(--color-border);
    padding: 10px 20px 20px;
    background: #fff;
  }

  .primary-navigation.is-open {
    display: flex;
    flex-direction: column;
  }

  .primary-navigation > a:not(.button) {
    border-bottom: 1px solid #f2f4f7;
    padding: 14px 2px;
  }

  .nav-cta {
    margin: 14px 0 0;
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
