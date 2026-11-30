# EcoCycle ML Service

Layanan ML untuk aplikasi EcoCycle. Service menjalankan model **MobileNetV2** (TFLite) untuk mengklasifikasikan gambar sampah ke 4 kelas: `Hazardous`, `Non-Recyclable`, `Organic`, dan `Recyclable`. Untuk sampah organik, rule-based + fuzzy logic menentukan tujuan pengolahan: **pakan magot (BSF)** atau **kompos**. Kelas lain dipetakan ke daur ulang atau penanganan khusus.

Jika model tidak tersedia, service otomatis jatuh ke `mock-engine` (mode simulasi) agar integrasi tetap dapat diuji.

## Status Model

- Model: `app/models/mobilenetv2_waste_classifier.tflite`
- Engine default: `mobilenetv2-tflite` (mode `production`)
- Confidence: probabilitas softmax kelas terpilih
- Fallback: `mock-engine` (mode `simulation`, `confidence = null`)
- Evaluasi test set: akurasi 72.7%, top-3 95.9%

## Tujuan Pengolahan (Rule + Fuzzy)

| Kelas model | Tujuan |
| --- | --- |
| `Organic` | `pakan_maggot` (animal_feed) atau `kompos` (fertilizer), diputuskan fuzzy |
| `Recyclable` | `daur_ulang` (recycling) |
| `Hazardous` | `penanganan_khusus` (not_suitable) |
| `Non-Recyclable` | `tidak_disarankan` (not_suitable) |

Fuzzy Mamdani untuk organik memakai tiga input:

- `organic_probability`: probabilitas kelas Organic dari CNN.
- `certainty_margin`: selisih probabilitas Organic terhadap kelas lain.
- `moisture_proxy`: heuristik dari warna gambar (saturasi, kehijauan, kecerahan) sebagai pendekatan kadar air/kesegaran.

Aturan fuzzy dan detail perhitungan dikembalikan pada field `fuzzy` di respons `analyze`.

## Teknologi

- Python 3.11+
- FastAPI + Pydantic v2 + Uvicorn
- Pillow
- ai-edge-litert (LiteRT/TFLite runtime) + numpy
- pytest

## Struktur

```text
app/
  main.py
  api/
    deps.py
    v1/
      router.py
      endpoints/ (analyze, categories, health, model, recommendations)
  core/ (config, exceptions)
  engines/ (base_engine, cnn_engine, mock_engine)
  repositories/ (processing_rule_repository, waste_repository)
  schemas/ (response, waste)
  services/ (analysis, classification, destination, image, recommendation)
  data/ (waste_categories.json, processing_rules.json)
  models/ (mobilenetv2_waste_classifier.tflite, class_names.json, ...)
tests/
docs/API.md
```

## Menjalankan Secara Lokal

```bash
cd ml-service
python -m venv .venv

# Windows PowerShell
.\.venv\Scripts\Activate.ps1
# Linux/macOS: source .venv/bin/activate

pip install -r requirements.txt
Copy-Item .env.example .env   # Linux/macOS: cp .env.example .env
```

Jalankan service dari **root folder `ml-service`** (bukan dari dalam `app/`):

```bash
uvicorn app.main:app --host 0.0.0.0 --port 8001 --reload
```

Atau di Windows gunakan script pembantu:

```powershell
.\run.ps1                  # default port 8001
.\run.ps1 -Port 8002 -Reload
```

Jika PowerShell memblokir eksekusi script:

```powershell
powershell -ExecutionPolicy Bypass -File .\run.ps1
```

Alternatif lain (tetap dari root `ml-service`): `python -m app.main`.

Swagger UI: `http://127.0.0.1:8001/docs`.

## Endpoint

| Method | Path | Keterangan |
| --- | --- | --- |
| POST | `/api/v1/analyze` | Analisis gambar (multipart, field `image`) |
| GET | `/api/v1/health` | Health check (juga `/health`) |
| GET | `/api/v1/categories` | Kategori dan jenis sampah |
| GET | `/api/v1/recommendations` | Rekomendasi pengolahan |
| GET | `/api/v1/model/status` | Status model |

Detail kontrak dan contoh request/response: [docs/API.md](docs/API.md).

## Konfigurasi

Semua konfigurasi dibaca dari environment, lihat `.env.example`.

| Variable | Default | Keterangan |
| --- | --- | --- |
| `APP_NAME` | `EcoCycle ML Service` | Nama service |
| `APP_VERSION` | `1.0.0` | Versi service |
| `ENVIRONMENT` | `development` | Environment |
| `API_PREFIX` | `/api/v1` | Prefix API |
| `HOST` / `PORT` | `0.0.0.0` / `8001` | Host/port Uvicorn |
| `MAX_IMAGE_SIZE_MB` | `5` | Batas ukuran gambar |
| `MAX_IMAGE_PIXELS` | `40000000` | Batas total piksel |
| `CORS_ORIGINS` | `*` | Origin diizinkan |
| `ML_ENGINE` | `auto` | `auto`, `cnn`, atau `mock` |
| `ML_MODEL_NAME` | `mobilenetv2_waste_classifier` | Nama model |
| `ML_MODEL_VERSION` | kosong | Versi model |
| `ML_MODEL_DIR` | `app/models` | Direktori model |
| `ML_MODEL_FILE` | `mobilenetv2_waste_classifier.tflite` | File model TFLite |
| `ML_REVIEW_CONF_THRESHOLD` | `0.6` | Ambang review confidence |
| `ML_REVIEW_MARGIN_THRESHOLD` | `0.15` | Ambang review margin |

## Preprocessing

Sesuai training: RGB, resize bilinear ke `224x224`, normalisasi `x / 127.5 - 1.0`, lalu softmax 4 kelas.

## Integrasi Laravel

```text
POST {ML_SERVICE_URL}/api/v1/analyze
multipart/form-data: image, scan_id, user_id
```

Laravel membaca `waste_name`, `waste_category`, `waste_type`, `recommendation_type`, `confidence`, `predicted_class`, `class_probabilities`, `destination`, `destination_label`, `destination_description`, `fuzzy`, dan `processing`. Data tujuan disimpan pada `analysis_result`, dan bonus koin diberikan saat analisis selesai.

Catatan operasional: backend memakai `QUEUE_CONNECTION=database`, sehingga jalankan `php artisan queue:work` agar scan diproses.

## Testing

```bash
pytest
```

Test integrasi engine memakai model TFLite asli bila `ai-edge-litert` dan file model tersedia (otomatis di-skip jika tidak).

## Catatan Keamanan

- Service tidak mengakses database Laravel.
- Gambar hanya diproses di memori dan tidak disimpan permanen.
- Batas ukuran/resolusi gambar diterapkan untuk mengurangi risiko resource exhaustion.
