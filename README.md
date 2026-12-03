# JANTERA: Aplikasi Web Evaluasi Risiko Penyakit Jantung untuk Membantu Prioritisasi Pemeriksaan Lanjutan di Poli Jantung RS Jantung Pratama Sentosa

Proyek Akhir Mata Kuliah Kapita Selekta (`B10CKP02405`) - **Jalur C (AI Prediktif)**, **Kasus C2**, **Kelompok 1**.

> **Peringatan Klinis Permanen:**  
> **JANTERA** adalah prototipe akademik berbasis data publik dan simulasi. Hasil prediksi sistem **bukan diagnosis medis**, **belum tervalidasi secara klinis**, dan **tidak boleh digunakan untuk pengambilan keputusan klinis atau tata laksana pasien nyata**. Label target `num = 1–4` pada dataset asli merepresentasikan indikasi penyempitan pembuluh darah angiografi (> 50% diameter) yang dibinerisasi untuk simulasi prioritisasi antrean, **bukan** tingkat keparahan penyakit pasien.

---

## Identitas & Peran Kelompok

| Nama                    | NIM            | Peran dalam Tim                             |
| ----------------------- | -------------- | ------------------------------------------- |
| **Syahruramadan Kahar** | `240210501012` | Koordinator & Penulis; Pengembang & Penguji |
| **Risna Asri**          | `240210501023` | Analis Kasus; Perancang                     |

---

## Tujuan & Fokus Kasus C2

Poli jantung menghadapi kepadatan kunjungan yang memerlukan penapisan awal untuk menentukan urutan pemeriksaan lanjutan. **JANTERA** dikembangkan sebagai prototipe sistem informasi triase berbasis evaluasi 13 atribut klinis untuk membantu mengelompokkan pasien simulasi ke dalam kategori antrean **`Prioritas (A)`** atau **`Reguler (B)`** beserta penerbitan nomor antrean berurut (`A-001`, `B-001`, dst.) dan pencatatan jejak audit (_audit log_).

Sesuai karakteristik **Kasus C2 (data berukuran kecil - 303 observasi)**, fokus penelitian dan rekayasa sistem meliputi:

1. **Validasi Silang yang Ketat:** Seluruh kandidat model dievaluasi menggunakan **Stratified 5-Fold Cross-Validation** (`shuffle=True`, `random_state=42`) agar estimasi kinerja tetap stabil dan tidak bias oleh pemisahan acak tunggal.
2. **Transparansi & Interpretasi Kontribusi Seluruh 13 Atribut Klinis:**
   - Pada halaman **Hasil Evaluasi Antrean** Perawat, sistem menampilkan **kontribusi matematis seluruh 13 atribut klinis** pasien secara terurut dari dampak absolut terbesar ke terkecil (`all_factors` dari pipeline Regresi Logistik FastAPI, tersimpan ke `examinations.factor_contributions` dengan fallback deterministik untuk riwayat lama).
   - Dilengkapi batang indikator visual arah **`Prioritas (A)`** (`+`, oranye) vs **`Reguler (B)`** (`-`, hijau toska) serta **kotak keterangan cara membaca (anti-salah tafsir)** agar tidak disalahartikan sebagai hubungan sebab-akibat atau diagnosis medis.
3. **Evaluasi Kinerja per Subkelompok:** Menguji konsistensi performa model berdasarkan subkelompok **jenis kelamin** (Pria `n = 206` vs. Wanita `n = 97`) dan **kelompok usia** (`< 55 tahun` `n = 143` vs. `>= 55 tahun` `n = 160`).
4. **Simulasi Ambang Keputusan (_Decision Threshold_) Interaktif:** Halaman **Informasi Sistem** Admin menyediakan _slider_ simulasi ambang (`0,30–0,70`) untuk meninjau perubahan Sensitivitas (Recall), Spesifisitas, _False Negative_ (FN), _False Positive_ (FP), dan estimasi jumlah antrean kategori A/B secara interaktif dari `model_comparison.json`.
5. **Keterbatasan Data & Etika:** Membahas secara terbuka keterbatasan ukuran sampel (303 baris), ketimpangan proporsi subkelompok, konteks historis dataset (Cleveland, 1989), serta batas penggunaan sistem hanya sebagai alat bantu simulasi akademik (dengan peringatan klinis permanen pada halaman prediksi/evaluasi dan nomor NIK fiktif 16 digit utuh tanpa sensor bintang).

---

## Arsitektur Ringkas

```text
Browser (Blade + Tailwind CSS + Visualisasi Grafik/Chart)
        │
        ▼
Laravel 12 (Autentikasi, RBAC Admin/Perawat, Validasi, Eloquent, Audit Log)
        ├──► MySQL (5 tabel utama: users, patients, examinations, queues, audit_logs)
        │
        └──► API Bridge (REST JSON via HTTPX/Laravel HTTP Client)
                    │
                    ▼
             FastAPI (Python + scikit-learn, port 8001)
                    ├──► model.pkl (Pipeline Preprocessing + Regresi Logistik)
                    └──► model_comparison.json (Komparasi 5 model, koefisien, subkelompok)
```

---

## Teknologi & Versi Aktual

Seluruh versi berikut diverifikasi langsung dari lingkungan pengembangan dan berkas konfigurasi repositori (`composer.json`, `composer.lock`, `package.json`, `ml-service/requirements.txt`, dan `.venv`):

| Komponen                     | Teknologi                                    | Versi Aktual / Terkonfigurasi                                                                                                                                                                                                           |
| ---------------------------- | -------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Runtime PHP**              | PHP                                          | `8.5.11` (`composer.json`: `^8.2`)                                                                                                                                                                                                      |
| **Backend Web Framework**    | Laravel Framework                            | `12.70.0` (`composer.json`: `^12.0`)                                                                                                                                                                                                    |
| **Paket UI & Komponen**      | Laravel Blade & Tailwind CSS                 | Blade Templates & Vanilla JS _(catatan: `livewire/livewire` `v4.4.7` masih tercantum di `composer.json`/`composer.lock`, namun seluruh antarmuka aktif dibangun menggunakan Blade + Tailwind CSS + JavaScript tanpa komponen Livewire)_ |
| **Styling & Frontend Build** | Tailwind CSS, Vite, Node.js / npm            | Tailwind CSS `^4.0.0` (Play CDN pada layout Blade & `@tailwindcss/vite` `^4.0.0`), Vite `^6.0.11`, Node `v24.10.0`, npm `11.6.1`                                                                                                        |
| **Visualisasi Data**         | Grafik Bar & Donut Dinamis                   | Grafik SVG & CSS dinamis terintegrasi Blade (tanpa ketergantungan eksternal tambahan)                                                                                                                                                   |
| **Basis Data**               | MySQL / MariaDB (serta SQLite lokal)         | MariaDB `10.4.32` (XAMPP lokal); `DB_CONNECTION` dikonfigurasi lewat `.env`                                                                                                                                                             |
| **Runtime ML**               | Python                                       | `3.14.5` (virtual environment `.venv` di root `jantera/`)                                                                                                                                                                               |
| **API Inferensi ML**         | FastAPI, Uvicorn, Pydantic, HTTPX            | FastAPI `0.162.4`, Uvicorn `0.54.0`, Pydantic `2.14.3`, HTTPX `0.28.1`                                                                                                                                                                  |
| **Pustaka Machine Learning** | scikit-learn, pandas, numpy, joblib, IPython | scikit-learn `1.9.1`, pandas `3.1.1`, numpy `2.5.4`, joblib `1.6.0`, IPython `9.18.1`                                                                                                                                                   |

---

## Dataset & Ringkasan Model Terpilih

### Dataset

- **Nama & Subset:** UCI Heart Disease - Subset Cleveland (`ml-service/data/heart_cleveland.csv`)
- **Ukuran & Atribut:** `303` observasi (`164` kelas `0` / Reguler; `139` kelas `1` / Prioritas), `13` atribut klinis (`age`, `sex`, `cp`, `trestbps`, `chol`, `fbs`, `restecg`, `thalach`, `exang`, `oldpeak`, `slope`, `ca`, `thal`), ID Dataset: `45`
- **Sumber:** <https://archive.ics.uci.edu/dataset/45/heart-disease>
- **Lisensi:** Creative Commons Attribution 4.0 International (**CC BY 4.0**)
- **Atribusi:** Janosi, A., Steinbrunn, W., Pfisterer, M., & Detrano, R. (1989). _Heart Disease_ [Dataset]. UCI Machine Learning Repository.
- **Privasi & Data Simulasi:** Dataset publik telah dide-identifikasi. Seluruh identitas pasien di dalam aplikasi web (nama lengkap, nomor rekam medis `RM-xxxx`, dan NIK 16 digit) adalah **100% data simulasi fiktif**.

### Model Aktif & Komparasi 5 Model (Stratified 5-Fold CV)

Model aktif yang digunakan pada layanan inferensi (`ml-service/model.pkl`) adalah **Regresi Logistik (Logistic Regression)** (`solver=lbfgs, max_iter=1000, C=1.0`) yang dipilih secara objektif dari komparasi 5 model pada `ml-service/model_comparison.json`:

|        Peringkat | Model Kandidat                                  |    Akurasi | Sensitivitas (Recall) | Spesifisitas |    Presisi |   F1-Score |    ROC-AUC |
| ---------------: | ----------------------------------------------- | ---------: | --------------------: | -----------: | ---------: | ---------: | ---------: |
| **1 (Terpilih)** | **Regresi Logistik (Logistic Regression)**      | **85,48%** |            **79,86%** |   **90,24%** | **87,40%** | **83,46%** | **91,45%** |
|                2 | Support Vector Machine (RBF Kernel)             |     84,49% |                80,58% |       87,80% |     84,85% |     82,66% |     90,30% |
|                3 | K-Nearest Neighbors (KNN, `k=7`)                |     83,83% |                79,14% |       87,80% |     84,62% |     81,78% |     89,11% |
|                4 | Random Forest (`n_estimators=100, max_depth=6`) |     83,50% |                79,14% |       87,20% |     83,97% |     81,48% |     91,42% |
|                5 | Decision Tree (`max_depth=4, criterion=gini`)   |     77,23% |                68,35% |       84,76% |     79,17% |     73,36% |     79,32% |

- **Confusion Matrix Regresi Logistik (Stratified 5-Fold CV, `n = 303`):**
  - True Negative (**TN**) = `148` | False Positive (**FP**) = `16`
  - False Negative (**FN**) = `28` | True Positive (**TP**) = `111`
- **Ringkasan Uji Subkelompok (Regresi Logistik):**
  - **Jenis Kelamin:** Pria (`n = 206`, Akurasi `83,01%`, Recall `81,58%`, Spesifisitas `84,78%`) | Wanita (`n = 97`, Akurasi `90,72%`, Recall `72,00%`, Spesifisitas `97,22%`).
  - **Kelompok Usia:** `< 55 tahun` (`n = 143`, Akurasi `88,11%`, Recall `77,27%`, Spesifisitas `92,93%`) | `>= 55 tahun` (`n = 160`, Akurasi `83,12%`, Recall `81,05%`, Spesifisitas `86,15%`).

---

## Struktur Repositori

```text
jantera/
├── README.md                                  # Dokumentasi utama proyek
├── .gitignore                                 # Aturan pengecualian rahasia, vendor, cache, & venv
├── pyrightconfig.json                         # Konfigurasi interpreter Python (.venv) untuk editor
├── .venv/                                     # Virtual environment Python utama (lokal, di-ignore Git)
├── laravel-app/                               # Aplikasi web Laravel (Admin, Perawat, Antrean, Audit Log)
│   ├── app/                                   # Controller, Model, Middleware, Service, & PredictionApiService
│   ├── config/                                # Konfigurasi aplikasi (`Asia/Jakarta`, locale `id`) & `services.ml_service`
│   ├── database/                              # Migrasi (termasuk `factor_contributions`), factory, & seeder simulasi (`SimulationQueueSeeder`)
│   ├── resources/                             # Blade views, layout, komponen (`page-loader`, `vendor/pagination/jantera`), & CSS/JS
│   ├── routes/                                # Definisi rute web & RBAC (web.php)
│   ├── tests/                                 # Pengujian Feature & Unit (PHPUnit)
│   └── .env.example                           # Contoh konfigurasi lingkungan Laravel
├── ml-service/                                # Layanan inferensi & pelatihan model ML
│   ├── data/heart_cleveland.csv               # Dataset UCI Heart Disease Cleveland (303 baris)
│   ├── EDA_JANTERA.ipynb                      # Notebook eksplorasi data & analisis klinis
│   ├── download_data.py                       # Utilitas unduh dataset
│   ├── train_model.py                         # Pelatihan, CV 5-Fold, komparasi 5 model, & uji subkelompok
│   ├── main.py                                # API FastAPI (/health, /predict, /model-info, /metrics)
│   ├── test_client.py                         # Pengujian otomatis endpoint FastAPI
│   ├── model.pkl                              # Artefak pipeline model terpilih
│   ├── model_comparison.json                  # Hasil komparasi 5 model, koefisien, & evaluasi subkelompok
│   └── requirements.txt                       # Daftar dependensi Python
└── docs/                                      # Portofolio Proyek Akhir Pertemuan 10–16
    ├── README.md                              # Indeks isi folder portofolio
    ├── 01-proposal-awal/                      # Proposal awal 2 halaman & rencana kerja
    ├── 02-draf-topik-dan-umpan-balik/         # Draf topik, baseline, & umpan balik sejawat
    ├── 03-rancangan-dan-diagram/              # Diagram arsitektur, alur sistem, & catatan etika data
    ├── 04-proposal-akhir-dan-presentasi/      # Proposal akhir lengkap & salindia presentasi
    └── 05-log-pengujian-ai-dan-refleksi/      # Log pengujian, verifikasi AI, & refleksi tim
```

---

## Cara Menjalankan di Localhost (Step-by-Step)

Pastikan sudah tersedia **PHP >= 8.2**, **Composer**, **Node.js & npm**, **Python 3**, dan **MySQL/MariaDB** (atau SQLite).

### 1. Menjalankan Layanan Machine Learning (`ml-service`)

Buka terminal di root folder `jantera/`:

1. **Aktifkan virtual environment `.venv` di root** (atau buat baru jika belum ada):

   ```powershell
   # Jika .venv belum ada:
   python -m venv .venv

   # Aktivasi di Windows PowerShell:
   .\.venv\Scripts\Activate.ps1
   ```

   _(Di Linux/macOS: `source .venv/bin/activate`)_

2. **Pasang dependensi Python:**

   ```powershell
   pip install -r ml-service/requirements.txt
   ```

3. **Latih ulang model & perbarui berkas evaluasi (opsional jika `model.pkl` sudah ada):**

   ```powershell
   cd ml-service
   python train_model.py
   ```

   Perintah ini menghasilkan `ml-service/model.pkl` dan `ml-service/model_comparison.json`.

4. **Jalankan server FastAPI di port default `8001`:**

   ```powershell
   uvicorn main:app --host 127.0.0.1 --port 8001
   ```

   Endpoint aktif: `http://127.0.0.1:8001` (`/health`, `/predict`, `/model-info`, `/metrics`, dan `/docs` untuk Swagger UI).

5. **Verifikasi endpoint ML (buka terminal baru di `jantera/ml-service` dengan `.venv` aktif):**
   ```powershell
   python test_client.py
   ```

---

### 2. Menjalankan Aplikasi Web (`laravel-app`)

Biarkan terminal `ml-service` tetap berjalan, lalu buka terminal baru di `jantera/laravel-app/`:

1. **Pasang dependensi PHP dan frontend:**

   ```powershell
   composer install
   npm install && npm run build
   ```

2. **Siapkan berkas konfigurasi lingkungan (`.env`):**

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. **Konfigurasi koneksi MySQL & URL FastAPI pada `laravel-app/.env`:**
   - Buat database kosong di MySQL (misalnya `jantera`).
   - Sesuaikan konfigurasi basis data dan layanan ML pada `.env`:

     ```env
     APP_LOCALE=id
     APP_FALLBACK_LOCALE=id
     APP_FAKER_LOCALE=id_ID

     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=jantera
     DB_USERNAME=root
     DB_PASSWORD=

     ML_SERVICE_URL=http://127.0.0.1:8001
     ML_SERVICE_TIMEOUT=5
     PREDICTION_API_URL=http://127.0.0.1:8001/predict
     ```

   - Atur `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` sesuai kebutuhan lokal sebelum menjalankan seeder.

4. **Jalankan migrasi & seeder data simulasi:**

   ```powershell
   php artisan migrate:fresh --seed
   ```

   Seeder (`AdminSeeder`, `PerawatSeeder`, `PatientSeeder`, dan `SimulationQueueSeeder`) akan membuat akun simulasi peran **Admin** dan **Perawat**, 20+ pasien uji fiktif (`RM-0001` dst.), serta riwayat antrean simulasi realistis untuk hari ini dan beberapa hari terakhir secara otomatis. Akun Admin membaca `ADMIN_EMAIL` / `ADMIN_PASSWORD` dari `.env` (dengan fallback seeder lokal), sedangkan akun demo Perawat tersedia pada seeder lokal untuk pengujian.

5. **Jalankan server aplikasi web Laravel:**

   ```powershell
   php artisan serve
   ```

   Buka aplikasi melalui peramban di: `http://127.0.0.1:8000`

6. **Jalankan pengujian otomatis Laravel (PHPUnit):**
   ```powershell
   php artisan test
   ```

---

## Status Proyek (Sesuai Rencana Kerja Pertemuan 10–16)

- **Pertemuan 10:** Pembagian peran anggota dan penyusunan rencana kerja tim
- **Pertemuan 11:** Penyusunan proposal awal (2 halaman)
- **Pertemuan 12:** Draf rancangan awal, diagram arsitektur/sistem, dan catatan etika data
- **Pertemuan 13:** Draf topik, eksperimen model baseline, dan umpan balik sejawat
- **Pertemuan 14:** Rancangan proposal, komparasi 5 model klasifikasi, uji kinerja per subkelompok, dan prototipe aplikasi web + ML berjalan
- **Pertemuan 15–16:** Finalisasi paket luaran akhir, pengisian lengkap berkas portofolio di `docs/`, dan presentasi akhir

---

## Pernyataan Penggunaan AI Generatif

- **Alat yang digunakan:** Gemini, Antigravity AI, dan Google Stitch.
- **Bagian yang dibantu:** Pembuatan _wireframe_ dan referensi desain antarmuka awal pada tahap perancangan (Google Stitch), penyusunan kerangka teks akademik, _refactoring_ tata letak antarmuka UI (Blade & Tailwind CSS), penyusunan skrip komparasi 5 model klasifikasi, simulasi _threshold_, dan evaluasi subkelompok pada Python, serta penyusunan dokumentasi `README.md`.
- **Cara verifikasi:**
  1. Menjalankan ulang sel `ml-service/EDA_JANTERA.ipynb` dan skrip `ml-service/train_model.py` secara mandiri.
  2. Mencocokkan angka metrik, _confusion matrix_, bobot fitur, dan hasil subkelompok dengan keluaran `ml-service/model_comparison.json`.
  3. Menjalankan rangkaian pengujian otomatis (`php artisan test` di `laravel-app` dan `python test_client.py` di `ml-service`).
  4. Menguji langsung alur operasional aplikasi di `localhost` (login RBAC Admin/Perawat, evaluasi triase 13 atribut, penerbitan antrean A/B, riwayat, statistik, dan halaman informasi sistem).

---

## Keamanan

- Seluruh kata sandi pengguna disimpan dalam bentuk _hash_ (bcrypt) melalui mekanisme hashing bawaan Laravel.
- Tidak ada kata sandi nyata produksi, token eksternal, atau API key yang disimpan di dalam repositori Git; kata sandi demo lokal pada seeder, test otomatis, dan tombol pengisi cepat halaman login hanya digunakan untuk simulasi lokal akademik.
- Seluruh konfigurasi sensitif dikelola melalui berkas `.env` yang dikecualikan oleh `.gitignore`; hanya templat non-sensitif (`.env.example`) yang disertakan di repositori.
