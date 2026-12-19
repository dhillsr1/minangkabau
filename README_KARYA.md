# Data Karya

## Nama Produk
ProtoDev — Web Pembelajaran Budaya Minangkabau

## Nama Tim
ProtoDev

## Kategori
Edukasi / Literasi Budaya Berbasis AI

## Deskripsi Singkat
ProtoDev adalah web pembelajaran interaktif untuk mengenal budaya Minangkabau. Pengguna dapat mempelajari materi budaya, menjelajah motif, melihat peta budaya, mengerjakan kuis, dan bertanya langsung ke asisten AI.

## Deskripsi Produk
ProtoDev membantu masyarakat, pelajar, dan generasi muda mempelajari budaya Minangkabau dengan cara yang lebih mudah dan menarik. Materi disajikan dalam tampilan desktop interaktif yang berisi kategori budaya seperti sejarah, adat, falsafah, bahasa, seni, arsitektur, kuliner, tokoh, hingga permainan tradisional. 

Untuk mendukung pembelajaran, ProtoDev dilengkapi asisten AI yang dapat menjawab pertanyaan seputar budaya Minangkabau, serta fitur jelajah motif, peta budaya, kuis, dan galeri materi bergambar.

## Masalah yang Diangkat
Literasi budaya Minangkabau sering tersaji dalam bentuk yang kurang interaktif sehingga sulit menarik minat generasi muda. Informasi budaya juga tersebar dan tidak selalu mudah dipahami.

## Solusi
Menyediakan platform web interaktif yang menggabungkan materi budaya terkurasi, visual/foto, dan asisten AI dalam satu pengalaman belajar yang sederhana dan mudah diakses.

## Fitur Utama
- Materi Budaya Minangkabau (berbagai kategori lengkap dengan foto/gambar)
- Chat AI Budaya Minang (tanya jawab seputar budaya Minangkabau)
- Jelajah Motif Minangkabau (songket/ukiran beserta filosofi)
- Peta Budaya / lokasi budaya
- Kuis budaya interaktif
- Tampilan desktop interaktif (Infinity Desktop)
- Galeri/video YouTube budaya

## Target Pengguna
- Pelajar dan mahasiswa
- Generasi muda
- Masyarakat umum yang ingin mengenal budaya Minangkabau
- Guru/pendidik sebagai media bantu pembelajaran

## Teknologi yang Digunakan
- Laravel (PHP)
- Blade + Alpine.js
- Tailwind CSS
- Vite
- SQLite
- API AI (Gemini) untuk chatbot

## Cara Menjalankan (Lokal)
1. Install dependency PHP:
   ```bash
   composer install
   ```
2. Install dependency frontend:
   ```bash
   npm install
   ```
3. Salin environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Siapkan database:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan aplikasi:
   ```bash
   php artisan serve
   npm run dev
   ```

## Konfigurasi AI Chatbot
Tambahkan API key pada file `.env`:

```env
CHATBOT_API_KEY=your_api_key_here
CHATBOT_MODEL=gemini-3.1-flash-lite
```

## Anggota Tim
- (Isi nama anggota 1)
- (Isi nama anggota 2)
- (Isi nama anggota 3)

## Link Demo / Repository
- Demo: (isi link demo jika ada)
- Repository: (isi link repository jika ada)
