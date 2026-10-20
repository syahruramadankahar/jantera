# JANTERA

**JANTERA: Aplikasi Web Evaluasi Risiko Penyakit Jantung untuk Mengurai Antrean Pemeriksaan Lanjut di Poli Jantung RS Jantung Pratama Sentosa**

Proyek Akhir Mata Kuliah Kapita Selekta (B10CKP02405)
Jalur C (AI Prediktif), Kasus C2, Kelompok 1

| Nama | NIM |
|---|---|
| Syahruramadan Kahar | 240210501012 |
| Risna Asri | 240210501023 |

> **Peringatan:** JANTERA adalah prototipe pembelajaran. Hasil prediksi **bukan diagnosis** dan **tidak boleh dipakai langsung untuk keputusan klinis**.

## Tujuan

Poli jantung padat dan antrean pemeriksaan lanjut panjang. JANTERA memperkirakan risiko penyakit jantung dari atribut klinis dasar untuk membantu memprioritaskan pasien yang perlu diperiksa lebih dulu. Fokus kasus C2: data kecil, sehingga evaluasi memakai validasi silang dan keterbatasan ukuran data dibahas.

## Arsitektur ringkas

```
Browser (Blade + Livewire + Tailwind + Chart.js)
        |
Laravel (rute, validasi, Eloquent) ---> MySQL
        |
FastAPI (Python, scikit-learn) --- model hasil train.py
```

## Teknologi

| Komponen | Teknologi | Versi |
|---|---|---|
| Backend dan antarmuka | Laravel, Livewire, Tailwind CSS, Chart.js | [isi] |
| Basis data | MySQL | [isi] |
| Machine learning | Python, pandas, scikit-learn, FastAPI | [isi] |

## Dataset

UCI Heart Disease (Cleveland), 303 baris, id 45.
Sumber: https://archive.ics.uci.edu/dataset/45/heart-disease
Lisensi: CC BY 4.0
Atribusi: Janosi, Steinbrunn, Pfisterer, Detrano. *Heart Disease*. UCI Machine Learning Repository.
Data sudah de-identifikasi. Proyek ini tidak memakai data pasien nyata.

## Struktur repositori

```
jantera/
├── README.md
├── .gitignore
├── laravel-app/    aplikasi web
├── ml-service/     data, train.py, layanan FastAPI
└── docs/           proposal, diagram, log pengujian, portofolio
```

## Cara menjalankan

Akan dilengkapi setelah aplikasi berjalan (instalasi Laravel, migrasi basis data, menjalankan layanan FastAPI).

## Status

- [x] Pembagian peran dan rencana kerja
- [ ] Proposal awal (pertemuan 11)
- [ ] Pipeline dan model baseline
- [ ] Prototipe aplikasi (pertemuan 14)
- [ ] Paket luaran akhir (pertemuan 15-16)

## Pernyataan penggunaan AI generatif

Alat: [isi]. Bagian yang dibantu: [isi]. Cara verifikasi: [isi].

## Keamanan

Kata sandi, token, dan kunci API tidak disimpan di repositori. Gunakan `.env` (tidak ikut di-commit); contoh konfigurasi ada di `.env.example`.
