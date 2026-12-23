# TEMUIN frontend

Frontend TEMUIN memakai Vue 3, Vite, Vue Router, Axios, dan Lucide Vue.

## Menjalankan aplikasi

```sh
npm install
npm run dev
```

Build untuk produksi:

```sh
npm run build
```

## Struktur sumber

```text
src/
├── components/       # Header, footer, dan kartu reusable
├── router/           # Rute Vue Router
├── services/         # Axios API client
├── views/public/     # Halaman publik
├── App.vue
├── main.js
└── style.css
```

API client memakai `http://127.0.0.1:8000/api` secara default. Atur
`VITE_API_BASE_URL` di file `.env.local` untuk mengganti base URL.
Homepage saat ini memakai profil teknisi contoh dan belum meminta data API.
