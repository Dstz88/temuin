<script setup>
import { Wrench } from '@lucide/vue'
</script>

<template>
  <footer class="site-footer">
    <div class="footer-main">
      <div class="footer-brand">
        <a class="brand" href="#top" aria-label="TEMUIN, kembali ke beranda">
          <span class="brand-mark" aria-hidden="true">
            <Wrench :size="18" :stroke-width="2.3" />
          </span>
          <span>temuin<span class="brand-period">.</span></span>
        </a>
        <p>Temukan teknisi, bereskan masalah elektronik.</p>
      </div>
      <nav class="footer-links" aria-label="Navigasi footer">
        <a href="#categories">Layanan</a>
        <a href="#technicians">Teknisi</a>
        <a href="#how-it-works">Cara kerja</a>
      </nav>
    </div>
    <div class="footer-bottom">
      <span>© {{ new Date().getFullYear() }} TEMUIN. Semua hak dilindungi.</span>
      <span>Dibuat untuk rumah yang lebih nyaman.</span>
    </div>
  </footer>
</template>

<style scoped>
.site-footer {
  border-top: 1px solid var(--color-border);
  padding: 42px max(32px, calc((100% - 1184px) / 2)) 24px;
}

.footer-main,
.footer-bottom {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  color: var(--color-ink);
  font-family: var(--font-heading);
  font-size: 21px;
  font-weight: 800;
  letter-spacing: -1px;
  text-decoration: none;
}

.brand-mark {
  display: grid;
  width: 32px;
  height: 32px;
  place-items: center;
  border-radius: 10px;
  color: #fff;
  background: var(--color-ink);
}

.brand-period {
  color: var(--color-accent);
}

.footer-brand p {
  margin: 12px 0 0;
  color: var(--color-muted);
  font-size: 13px;
}

.footer-links {
  display: flex;
  gap: 26px;
}

.footer-links a {
  color: #475467;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
}

.footer-links a:hover {
  color: var(--color-accent);
}

.footer-bottom {
  gap: 16px;
  border-top: 1px solid var(--color-border);
  margin-top: 34px;
  padding-top: 19px;
  color: var(--color-muted);
  font-size: 12px;
}

@media (max-width: 620px) {
  .site-footer {
    padding: 34px 20px 20px;
  }

  .footer-main {
    align-items: flex-start;
    flex-direction: column;
    gap: 26px;
  }

  .footer-links {
    flex-wrap: wrap;
    gap: 18px;
  }

  .footer-bottom {
    align-items: flex-start;
    flex-direction: column;
    gap: 8px;
  }
}
</style>
