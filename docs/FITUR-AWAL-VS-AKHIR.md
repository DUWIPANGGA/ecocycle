# Dokumen Perbandingan Fitur — EcoCycle
## Fitur Awal (Mobile-Only) vs Fitur Akhir (Terintegrasi)

| Item | Keterangan |
| --- | --- |
| Proyek | EcoCycle — aplikasi pengelolaan sampah berbasis AI |
| Periode pengembangan | 24 November 2026 – 30 November 2026 |
| Lingkup dokumen | Perbandingan fitur mobile awal dengan kondisi akhir (mobile + backend + ML) |
| Fungsi dokumen | Lampiran ruang lingkup pekerjaan untuk penyusunan invoice |
| Status akhir | Selesai dan terverifikasi (lihat Bagian 7) |

---

## 1. Ringkasan Eksekutif

Pada tahap awal, proyek **hanya memiliki aplikasi mobile Flutter**. Aplikasi tersebut sudah memiliki kerangka antarmuka dan alur utama (login, dashboard, scan, riwayat, hadiah, profil), tetapi masih bersifat prototipe: backend berupa layanan Flask sederhana, token login masih dummy, klasifikasi belum memakai model AI nyata, dan penukaran hadiah belum terhubung penuh ke saldo serta stok server.

Pada tahap akhir, sistem dikembangkan menjadi **tiga komponen terintegrasi**:

1. **Mobile Flutter** — seluruh alur terhubung ke API produksi, menampilkan rekomendasi tujuan pengolahan dan sistem Tukar Koin yang berfungsi nyata.
2. **Backend Laravel** — REST API v1 dengan autentikasi Sanctum, pemrosesan scan asinkron (queue), sistem koin/reward, dan penyimpanan hasil analisis.
3. **ML Service (FastAPI)** — model MobileNetV2 (TFLite) untuk klasifikasi 4 kelas, ditambah rule-based + fuzzy logic untuk menentukan tujuan pengolahan.

---

## 2. Definisi Fitur Awal vs Fitur Akhir

**Fitur awal** adalah kondisi aplikasi mobile sebelum integrasi backend produksi dan ML, yaitu saat proyek baru berisi mobile beserta mini-backend prototipe (Flask + MySQL). Bukti yang digunakan: struktur halaman mobile, berkas `app.py` dan `backend_auth.py` di root proyek mobile, serta riwayat perubahan berkas.

**Fitur akhir** adalah kondisi sistem saat ini setelah pengembangan backend Laravel, layanan ML, dan penyempurnaan mobile.

> Catatan: berkas fitur mobile tidak tercatat pada riwayat Git (hanya scaffold Flutter yang ter-commit), sehingga daftar fitur awal direkonstruksi dari kode prototipe dan struktur aplikasi yang ada.

---

## 3. Fitur Awal Mobile (Sebelum Pengembangan)

| Modul | Fitur yang sudah ada | Keterangan kondisi awal |
| --- | --- | --- |
| Autentikasi | Register, login, logout | Token disimpan di secure storage; backend prototipe mengembalikan token dummy |
| Dashboard | Sapaan pengguna, ringkasan statistik, aktivitas terbaru, tombol pindai | Data ringkasan masih terbatas |
| Scan Sampah | Ambil gambar (kamera/galeri), unggah, tampilkan hasil klasifikasi dasar | Hasil: nama sampah, kategori, tipe, confidence, rekomendasi; belum ada tujuan pengolahan rinci |
| Simpan Scan | Simpan hasil + berat (kg), hitung poin | Prototipe: poin = berat × 20 |
| Riwayat | Daftar scan dan transaksi, detail, hapus | Data per pengguna masih memakai `user_id` default |
| Hadiah / Tukar Poin | Katalog hadiah dan alur penukaran poin | Belum terhubung penuh ke saldo, stok, dan riwayat penukaran |
| Profil | Lihat profil, edit nama/email, ganti password | Backend prototipe Flask |
| Fondasi teknis | Struktur feature-first, routing, tema, service locator, API client Dio, widget loading/error/empty | Siap dikembangkan, namun endpoint masih prototipe |
| Mini-backend | Flask + MySQL: auth, update profil, ganti password, simpan scan, riwayat, redeem | Token dummy, `user_id` hardcoded, tanpa validasi stok |

---

## 4. Fitur yang Ditambahkan / Disempurnakan

### 4.1 Aplikasi Mobile

| Modul | Fitur baru / penyempurnaan | Dampak |
| --- | --- | --- |
| Integrasi API | Seluruh alur mobile diarahkan ke Laravel API v1 (`/auth`, `/scans`, `/dashboard`, `/rewards`) dengan token Sanctum | Aplikasi memakai data nyata per pengguna |
| Scan Sampah | Unggah gambar ke backend, polling status (`pending`/`completed`/`failed`), tampilkan kelas prediksi + probabilitas + badge mode produksi/simulasi | Hasil analisis AI nyata, bukan simulasi lokal |
| **Rekomendasi Tujuan** | Kartu **“Tujuan Pengolahan”**: label tujuan (Pakan Magot, Kompos, Daur Ulang, Penanganan Khusus, Tidak Disarankan), deskripsi, langkah pengolahan bernomor, dan kotak peringatan keselamatan | Pengguna tahu sampah harus dibawa/diolah ke mana |
| Riwayat | Detail scan menampilkan tujuan pengolahan, kategori, tipe, langkah, dan peringatan; status analisis; hapus riwayat | Riwayat menjadi informatif dan dapat dikelola |
| **Tukar Koin** | Halaman Tukar Koin nyata: saldo koin (didapat/terpakai), katalog hadiah dinamis (biaya, stok, ikon), konfirmasi penukaran, POST redeem, pembaruan saldo, riwayat penukaran, pull-to-refresh, error + retry | Penukaran koin berfungsi end-to-end |
| Dashboard | Badge koin, aktivitas terbaru memakai label tujuan, tombol navigasi langsung ke tab Pindai/Tukar Koin/Riwayat | Informasi koin dan tujuan mudah diakses |
| Teknis | Perbaikan base URL LAN, izin INTERNET + cleartext traffic, optimasi memori Gradle, `flutter analyze` bersih, build APK | Aplikasi stabil dan dapat dipasang di perangkat |

### 4.2 Backend Laravel (Pekerjaan Pendukung)

| Area | Yang dibangun |
| --- | --- |
| API v1 | Auth Sanctum (register, login, me, logout, profil, password), kategori/jenis sampah, metode/panduan pengolahan, scan, dashboard, reward/koin |
| Scan | Upload gambar, pemrosesan asinkron via queue, penyimpanan hasil analisis (termasuk destination, fuzzy, class probabilities), resource respons |
| Sistem Koin | Tabel `coins` pada user, `coin_transactions`, `rewards`, `reward_redemptions`; bonus 10 koin per scan (idempoten); redeem atomik dengan validasi saldo & stok |
| Endpoint Koin | `GET /rewards`, `GET /rewards/redemptions`, `POST /rewards/{id}/redeem`, `GET /wallet/transactions` |
| Integrasi ML | `MLServiceClient` meneruskan data tujuan, probabilitas kelas, dan detail fuzzy dari ML service |
| Kualitas | 40 automated test lulus (186 assertion), seeder hadiah |

### 4.3 ML Service (Pekerjaan Pendukung)

| Area | Yang dibangun |
| --- | --- |
| Model | MobileNetV2 (TFLite/LiteRT), 4 kelas: Hazardous, Non-Recyclable, Organic, Recyclable |
| Preprocessing | RGB, resize bilinear 224×224, normalisasi `x/127.5 - 1.0`, softmax |
| Tujuan Pengolahan | Rule-based + fuzzy Mamdani: Organic → pakan magot / kompos; Recyclable → daur ulang; Hazardous → penanganan khusus; Non-Recyclable → tidak disarankan |
| API | `/analyze`, `/health`, `/model/status`, `/categories`; fallback otomatis ke mode simulasi bila model tidak tersedia |
| Kualitas | 26 automated test lulus; evaluasi model akurasi 72,7% dan top-3 95,9% |

---

## 5. Fitur Akhir Mobile (Kondisi Saat Ini)

| Modul | Kemampuan akhir |
| --- | --- |
| Autentikasi | Register, login, auto-login, logout, sesi token aman |
| Dashboard | Sapaan, ringkasan statistik, badge koin, aktivitas terbaru dengan label tujuan, navigasi cepat |
| Scan | Ambil gambar kamera/galeri, unggah, status analisis, confidence, kelas prediksi, probabilitas, mode produksi/simulasi |
| Rekomendasi | Tujuan pengolahan, deskripsi, langkah bernomor, peringatan keselamatan |
| Riwayat | Daftar scan, detail lengkap (tujuan/langkah/peringatan), hapus |
| Tukar Koin | Saldo, katalog hadiah, stok, konfirmasi, redeem, riwayat penukaran, refresh |
| Profil | Lihat/edit profil, ganti password |

---

## 6. Perbandingan Ringkas

| Aspek | Awal | Akhir |
| --- | --- | --- |
| Cakupan sistem | Mobile + mini-backend Flask | Mobile + Laravel API + ML service |
| Autentikasi | Token dummy | Sanctum token, data per pengguna |
| Klasifikasi sampah | Simulasi/prototipe | MobileNetV2 TFLite (4 kelas) |
| Rekomendasi tujuan | Belum ada | Rule-based + fuzzy (pakan magot/kompos/daur ulang/penanganan khusus) |
| Poin/Koin | Poin dari berat (×20), redeem sederhana | Koin dari scan (+10), saldo, stok, ledger transaksi, redeem atomik |
| Riwayat | Dasar | Detail tujuan, langkah, peringatan |
| Penukaran hadiah | Belum terhubung penuh | Berfungsi end-to-end |
| Pengujian | Manual | 40 test backend, 26 test ML, analisis Flutter bersih, uji E2E API |

---

## 7. Bukti Penyelesaian & Verifikasi

| Verifikasi | Hasil |
| --- | --- |
| `flutter analyze` | No issues found |
| `php artisan test` (backend) | 40 passed, 186 assertions |
| `pytest` (ML service) | 26 passed |
| Uji E2E API | Health ML `model_deployed: true`; scan `completed` mode produksi; destination + langkah + peringatan tersimpan; koin +10 |
| Uji redeem | Saldo 200 → 120 setelah menukar hadiah 80 koin; stok berkurang; ledger mencatat `scan_reward +10` dan `redemption -80` |
| Build mobile | APK debug berhasil dibangun dan siap dipasang |

---

## 8. Deliverable untuk Invoice

| No | Deliverable | Deskripsi | Qty | Satuan |
| --- | --- | --- | --- | --- |
| 1 | Aplikasi mobile — penyempurnaan UI/UX | Penyempurnaan dashboard, scan, riwayat, hadiah, profil | 1 | paket |
| 2 | Integrasi mobile ↔ backend | Auth, scan, riwayat, dashboard, profil ke API v1 | 1 | paket |
| 3 | Fitur rekomendasi tujuan pengolahan | Kartu tujuan, langkah, peringatan di scan & riwayat | 1 | paket |
| 4 | Fitur Tukar Koin | Saldo, katalog, redeem, riwayat penukaran | 1 | paket |
| 5 | Backend Laravel REST API | Auth, scan async, dashboard, reward/koin, database, seeder | 1 | paket |
| 6 | Layanan ML | Model MobileNetV2, rule+fuzzy destination, API | 1 | paket |
| 7 | Pengujian & QA | Unit/feature/E2E, perbaikan bug | 1 | paket |
| 8 | Build & kesiapan rilis | Konfigurasi perangkat, build APK | 1 | paket |

> Harga satuan dan jumlah nominal **tidak diisi** dalam dokumen ini karena belum ada data tarif. Isi pada kolom invoice di Bagian 9.

---

## 9. Draft Invoice (Siap Diisi)

```text
INVOICE

No. Invoice   : [INV-XXXX-XXX]
Tanggal       : [dd/mm/yyyy]
Jatuh Tempo   : [dd/mm/yyyy]

Dari          : [Nama / Perusahaan]
Alamat        : [Alamat]
Kontak        : [Email / Telepon]

Kepada        : [Nama Klien / Perusahaan]
Alamat        : [Alamat Klien]

Deskripsi Pekerjaan                              Qty  Satuan   Harga Satuan   Jumlah
1. Penyempurnaan aplikasi mobile                  1   paket    Rp [.....]     Rp [.....]
2. Integrasi mobile dengan backend API            1   paket    Rp [.....]     Rp [.....]
3. Fitur rekomendasi tujuan pengolahan            1   paket    Rp [.....]     Rp [.....]
4. Fitur Tukar Koin                               1   paket    Rp [.....]     Rp [.....]
5. Backend Laravel REST API + database            1   paket    Rp [.....]     Rp [.....]
6. Layanan ML (MobileNetV2 + fuzzy)               1   paket    Rp [.....]     Rp [.....]
7. Pengujian & QA                                 1   paket    Rp [.....]     Rp [.....]
8. Build & kesiapan rilis (APK)                   1   paket    Rp [.....]     Rp [.....]
                                                             --------------------------
Subtotal                                                                    Rp [.....]
PPN [..]% (opsional)                                                        Rp [.....]
TOTAL                                                                       Rp [.....]

Terbilang: [..... rupiah]

Pembayaran ke:
Bank          : [Nama Bank]
No. Rekening  : [Nomor]
Atas Nama     : [Nama]

Catatan: pembayaran paling lambat [tanggal]. Bukti transfer dikirim ke [email].
```

---

## 10. Catatan & Asumsi

1. Dokumen ini membandingkan kondisi **awal (mobile-only + prototipe)** dengan kondisi **akhir (terintegrasi)**.
2. Fitur awal direkonstruksi dari kode prototipe (`app.py`, `backend_auth.py`) dan struktur aplikasi karena berkas fitur tidak tercatat di Git.
3. Tarif, data klien, nomor invoice, dan tanggal pada Bagian 9 belum diisi dan perlu dilengkapi.
4. Model ML memiliki akurasi 72,7% pada test set; hasil klasifikasi bersifat pendamping keputusan, bukan pengganti penilaian manusia.
5. Instalasi APK ke perangkat fisik masih menunggu perangkat terhubung dan berada pada jaringan yang sama dengan server.

---

## 11. Lampiran — Berkas Utama

**Mobile**
`lib/features/auth`, `lib/features/dashboard/presentation/pages/dashboard_page.dart`, `lib/features/scan/presentation/pages/scan_page.dart`, `lib/features/history/presentation/pages/history_page.dart`, `lib/features/rewards/presentation/pages/rewards_page.dart`, `lib/features/profile`, `lib/core/network/api_client.dart`

**Backend**
`routes/api.php`, `app/Http/Controllers/Api/V1/*`, `app/Services/{ScanService,CoinService,MLServiceClient,DashboardService}.php`, `app/Models/{Reward,CoinTransaction,RewardRedemption}.php`, `database/migrations/2026_11_29_0000{08,09,10,11}_*.php`, `tests/Feature/RewardTest.php`

**ML Service**
`app/engines/cnn_engine.py`, `app/services/destination_service.py`, `app/services/analysis_service.py`, `app/api/v1/endpoints/*`, `tests/test_cnn_engine.py`, `tests/test_destination.py`
