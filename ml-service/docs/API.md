# EcoCycle ML Service API

Base URL lokal: `http://127.0.0.1:8001`
API version prefix: `/api/v1`

Semua respons menggunakan JSON. Endpoint analisis menerima `multipart/form-data`.

> Service menjalankan model MobileNetV2 (TFLite) secara default. Jika model tidak tersedia, endpoint `analyze` otomatis jatuh ke mode simulasi dengan `confidence: null` dan `status: "simulated"`.

## Format Error

```json
{
  "success": false,
  "status": "error",
  "message": "Format gambar tidak didukung. Gunakan JPEG, JPG, PNG, atau WEBP.",
  "error_code": "unsupported_image_format",
  "detail": "Format gambar tidak didukung. Gunakan JPEG, JPG, PNG, atau WEBP."
}
```

Error code yang mungkin:

| Error code | HTTP | Keterangan |
| --- | --- | --- |
| `validation_error` | 422 | Field multipart tidak valid atau tidak lengkap |
| `empty_image` | 422 | File kosong |
| `invalid_image` | 422 | File bukan gambar valid / gambar rusak |
| `unsupported_image_format` | 415 | Format selain JPEG, JPG, PNG, WEBP |
| `image_too_large` | 413 | Ukuran atau resolusi melebihi batas |
| `http_error` | 404/405/etc | Route atau method tidak ditemukan |
| `internal_error` | 500 | Kesalahan internal service |

## POST /api/v1/analyze

Menganalisis gambar sampah.

### Request

`Content-Type: multipart/form-data`

| Field | Tipe | Wajib | Keterangan |
| --- | --- | --- | --- |
| `image` | file | ya | JPEG, JPG, PNG, atau WEBP |
| `scan_id` | integer | tidak | ID scan dari Laravel |
| `user_id` | integer | tidak | ID pengguna dari Laravel |

```bash
curl -X POST "http://127.0.0.1:8001/api/v1/analyze" \
  -F "image=@sampah.jpg" \
  -F "scan_id=12" \
  -F "user_id=3"
```

### Response 200 (produksi)

```json
{
  "success": true,
  "status": "completed",
  "message": "Analisis berhasil diselesaikan.",
  "data": {
    "waste_name": "Sampah Organik",
    "waste_slug": null,
    "waste_category": "organic",
    "waste_category_name": "Sampah Organik Basah",
    "waste_category_slug": "sampah-organik-basah",
    "waste_type": "wet",
    "confidence": 0.873,
    "mode": "production",
    "analysis_mode": "production",
    "recommendation_type": "animal_feed",
    "explanation": "Sampah organik ini memiliki kadar air dan kesegaran yang mendukung untuk difermentasi sebagai pakan larva Black Soldier Fly (magot).",
    "processing": {
      "recommendation": "animal_feed",
      "alternatives": ["kompos"],
      "is_suitable": true,
      "title": "Cocok Dijadikan Pakan Magot (BSF)",
      "description": "Sampah organik ini memiliki kadar air dan kesegaran yang mendukung untuk difermentasi sebagai pakan larva Black Soldier Fly (magot).",
      "steps": [
        "Pilah sampah organik dari plastik, logam, dan bahan kimia.",
        "Cacah menjadi bagian kecil agar lebih mudah dicerna magot."
      ],
      "safety_warning": [
        "Jangan berikan sampah yang berjamur parah atau bercampur bahan kimia."
      ]
    },
    "model": {
      "name": "mobilenetv2_waste_classifier",
      "version": null,
      "status": "deployed"
    },
    "metadata": {
      "processing_time_ms": 180,
      "mode": "production",
      "engine": "mobilenetv2-tflite",
      "image": {
        "filename": "sampah.jpg",
        "declared_content_type": "image/jpeg",
        "detected_format": "jpeg",
        "width": 1080,
        "height": 1080,
        "size_bytes": 184321
      }
    },
    "predicted_class": "Organic",
    "class_probabilities": {
      "Hazardous": 0.02,
      "Non-Recyclable": 0.03,
      "Organic": 0.90,
      "Recyclable": 0.05
    },
    "destination": "pakan_maggot",
    "destination_label": "Pakan Magot (BSF)",
    "destination_description": "Sampah organik ini cocok difermentasi sebagai pakan magot.",
    "fuzzy": {
      "applied": true,
      "inputs": {
        "organic_probability": 0.90,
        "certainty_margin": 0.85,
        "moisture_proxy": 0.72
      },
      "memberships": {
        "organic_high": 1.0,
        "moisture_wet": 0.7,
        "certainty_high": 1.0
      },
      "rules": [
        {"id": "R1", "description": "Organik tinggi + lembap + yakin -> pakan magot tinggi", "strength": 0.7, "consequent": 0.92}
      ],
      "maggot_fitness": 0.84,
      "threshold": 0.55,
      "decision": "pakan_maggot"
    }
  }
}
```

Catatan:

- Model mengklasifikasikan gambar ke 4 kelas: `Hazardous`, `Non-Recyclable`, `Organic`, `Recyclable`.
- Untuk kelas `Organic`, sistem fuzzy memutuskan tujuan `pakan_maggot` (pakan BSF) atau `kompos`; field `fuzzy` memuat rincian perhitungan.
- Kelas lain dipetakan rule-based: `Recyclable` -> `daur_ulang`, `Hazardous` -> `penanganan_khusus`, `Non-Recyclable` -> `tidak_disarankan`.
- `recommendation_type` selalu salah satu dari `fertilizer`, `animal_feed`, `recycling`, `other`, `not_suitable` untuk kompatibilitas Laravel.
- Pada mode simulasi, `status` bernilai `"simulated"`, `confidence` bernilai `null`, dan `destination` bernilai `null`.

## GET /api/v1/health

Juga tersedia di `/health` (tanpa prefix) untuk health probe Laravel.

```json
{
  "success": true,
  "status": "ok",
  "message": "ML Service berjalan dengan baik.",
  "data": {
    "service": "EcoCycle ML Service",
    "version": "1.0.0",
    "environment": "development",
    "model_status": "deployed",
    "model_deployed": true,
    "engine": "mobilenetv2-tflite",
    "uptime_seconds": 42,
    "max_image_size_bytes": 5242880,
    "timestamp": "2026-11-29T10:00:00+00:00"
  }
}
```

## GET /api/v1/categories

```json
{
  "success": true,
  "status": "ok",
  "message": "Daftar kategori sampah berhasil diambil.",
  "data": [
    {
      "code": "organic",
      "name": "Sampah Organik Basah",
      "slug": "sampah-organik-basah",
      "type": "wet",
      "description": "Sampah yang berasal dari makhluk hidup dan mudah terurai secara alami.",
      "types": [
        {
          "name": "Kulit Pisang",
          "slug": "kulit-pisang",
          "description": "Kulit buah pisang yang masih bersih dan tidak berjamur.",
          "category": "organic",
          "category_name": "Sampah Organik Basah",
          "category_slug": "sampah-organik-basah",
          "waste_type": "wet"
        }
      ]
    }
  ],
  "meta": {
    "total_categories": 2,
    "total_types": 14
  }
}
```

Daftar lengkap jenis sampah diringkas di contoh ini; respons aktual memuat semua jenis dari `app/data/waste_categories.json`.

## GET /api/v1/recommendations

```json
{
  "success": true,
  "status": "ok",
  "message": "Daftar rekomendasi pengolahan berhasil diambil.",
  "data": [
    {
      "type": "fertilizer",
      "label": "Fertilizer",
      "title": "Potensi Pupuk Kompos",
      "description": "Sampah ini berpotensi diolah menjadi pupuk atau kompos setelah melalui proses pengomposan.",
      "applicable_waste_slugs": [
        "ampas-kopi",
        "cangkang-telur",
        "daun-kering",
        "kulit-pisang",
        "sisa-sayuran"
      ]
    },
    {
      "type": "animal_feed",
      "label": "Animal Feed",
      "title": "Potensi Pakan Ternak",
      "description": "Sampah ini berpotensi menjadi bahan baku pakan ternak setelah melalui pengolahan dan pemeriksaan keamanan.",
      "applicable_waste_slugs": ["nasi-basi", "sisa-buah"]
    }
  ],
  "meta": {
    "total": 5
  }
}
```

Tipe rekomendasi: `fertilizer`, `animal_feed`, `recycling`, `other`, `not_suitable`.

## GET /api/v1/model/status

```json
{
  "success": true,
  "status": "deployed",
  "message": "Model AI aktif. Service berjalan dalam mode produksi.",
  "data": {
    "name": "mobilenetv2_waste_classifier",
    "version": null,
    "status": "deployed"
  }
}
```

Jika model/file tidak tersedia, `status` menjadi `not_deployed` dan service otomatis memakai `mock-engine` (mode simulasi).

## Integrasi Laravel

Konfigurasi backend:

```env
ML_SERVICE_URL=http://127.0.0.1:8001
ML_SERVICE_TIMEOUT=30
```

Laravel memanggil `POST /api/v1/analyze` dengan field `image`, `scan_id`, dan `user_id`. Field yang dibaca Laravel adalah `waste_name`, `waste_category`, `waste_type`, `recommendation_type`, `confidence`, `predicted_class`, `class_probabilities`, `destination`, `destination_label`, `destination_description`, `fuzzy`, dan `processing`. Backend Laravel menyimpan data tujuan pada `analysis_result` dan menampilkannya melalui `WasteScanResource`. Saat analisis selesai, Laravel memberi bonus koin (default 10) yang dapat ditukar melalui endpoint reward.

## Menjalankan Test

```bash
cd ml-service
pytest
```

Test menggunakan `TestClient` dan gambar yang dibuat di memori. Test integrasi engine memakai model TFLite asli bila `ai-edge-litert` dan file model tersedia (otomatis di-skip jika tidak).
