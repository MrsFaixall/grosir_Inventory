# Panduan Setup & Deploy: Grosir Teh Tini POS

Sistem POS & Inventory ini didesain agar dapat berjalan secara lokal maupun di-deploy ke server online.
- **Frontend React**: Di-deploy ke **Vercel**
- **Backend Laravel API**: Di-deploy ke **Railway**
- **Database PostgreSQL**: Menggunakan **Neon**

---

## 💻 1. Cara Menjalankan secara Lokal (Localhost)

Untuk menjalankan frontend React dan backend Laravel secara bersamaan di komputer lokal:

### Langkah A: Jalankan Backend Laravel
1. Buka terminal di folder root project.
2. Jalankan server Laravel:
   ```bash
   php artisan serve
   ```
   *Backend Anda sekarang berjalan di `http://127.0.0.1:8000`.*

### Langkah B: Jalankan Frontend React (Vite)
1. Buka terminal baru dan masuk ke folder `vite-frontend`:
   ```bash
   cd vite-frontend
   ```
2. Jalankan server pembangunan Vite:
   ```bash
   npm run dev
   ```
   *Frontend Anda sekarang berjalan di `http://localhost:5173`.*
3. Buka browser dan akses **`http://localhost:5173`**. Coba login menggunakan:
   - **Username**: `admin` | **Password**: `password` (untuk Admin)
   - **Username**: `kasir` | **Password**: `password` (untuk Kasir)

---

## ☁️ 2. Langkah-langkah Deploy Online (Sharex Mode)

Ikuti urutan langkah berikut agar aplikasi online di Vercel dapat terhubung ke database.

### Langkah A: Setup Database PostgreSQL di Neon
1. Masuk ke [neon.tech](https://neon.tech) dan daftarkan akun gratis.
2. Buat project baru, lalu salin **Connection String** yang diberikan. Formatnya seperti ini:
   `postgresql://neondb_owner:password-anda@ep-nama-host.ap-southeast-1.aws.neon.tech/neondb?sslmode=require`

### Langkah B: Deploy Backend ke Railway
1. Masuk ke [railway.app](https://railway.app) dan buat project baru.
2. Pilih **Deploy dari GitHub Repo** dan hubungkan ke repositori GitHub `grosir_Inventory`.
3. Buka tab **Variables** di Railway untuk project tersebut, lalu tambahkan variabel lingkungan berikut:
   - `DB_CONNECTION` = `pgsql`
   - `DB_HOST` = `ep-nama-host.ap-southeast-1.aws.neon.tech` (Salin dari Connection String Neon)
   - `DB_PORT` = `5432`
   - `DB_DATABASE` = `neondb`
   - `DB_USERNAME` = `neondb_owner` (Salin dari Connection String Neon)
   - `DB_PASSWORD` = `password-anda` (Salin dari Connection String Neon)
   - `APP_KEY` = `base64:....` (Salin isi `APP_KEY` dari file `.env` lokal Anda)
   - `APP_ENV` = `production`
   - `APP_DEBUG` = `false`
4. Deploy project. Railway akan otomatis menjalankan proses instalasi dan migrasi tabel database ke Neon.

### Langkah C: Konfigurasi Frontend di Vercel
1. Masuk ke dashboard **Vercel** Anda.
2. Pilih project **`grosir-inventory`**.
3. Masuk ke tab **Settings** -> pilih **General** di sebelah kiri.
4. Pada bagian **Root Directory**, ganti nilainya dari `.` (root) menjadi **`vite-frontend`**. Lalu klik **Save**.
5. Masuk ke menu **Environment Variables** di sebelah kiri. Tambahkan variabel baru:
   - **Key**: `VITE_API_URL`
   - **Value**: `https://[nama-app-railway-anda].up.railway.app` (Ganti dengan link HTTPS backend dari Railway Anda)
6. Setelah itu, masuk ke tab **Deployments** di bagian atas, klik tombol **Redeploy** (atau klik titik tiga di kanan -> pilih **Redeploy**).

Setelah proses build Vercel selesai, aplikasi online Anda di Vercel akan langsung aktif dan bisa digunakan untuk login serta mencatat transaksi POS secara langsung ke database Neon!
