<?php

namespace Database\Seeders;

use App\Models\ProcessingMethod;
use App\Models\WasteProcessingRule;
use App\Models\WasteType;
use Illuminate\Database\Seeder;

class WasteProcessingRuleSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            ['kulit-pisang', 'kompos-padat', 95, ['Cacah kulit pisang menjadi bagian kecil.', 'Campurkan dengan bahan kompos lain.', 'Tutup dan aduk setiap 3 hari.'], ['Hindari kulit pisang berjamur atau bercampur pestisida.']],
            ['kulit-pisang', 'pupuk-organik-cair', 85, ['Cacah kulit pisang.', 'Rendam dalam air dan tambahkan gula.', 'Fermentasi 7-14 hari dalam wadah tertutup.'], ['Encerkan sebelum digunakan.']],
            ['kulit-pisang', 'eco-enzyme', 90, ['Potong kecil kulit pisang.', 'Campur gula dan air dengan perbandingan 1:3:10.', 'Fermentasi 3 bulan dan buka tutup berkala.'], ['Jangan gunakan wadah kaca.']],
            ['kulit-pisang', 'pakan-ternak-fermentasi', 55, ['Pastikan kulit pisang segar dan bebas jamur.', 'Campur dengan dedak dan fermentasi minimal 3 hari.', 'Berikan sebagai campuran pakan, bukan pakan tunggal.'], ['Jangan memberi kulit pisang mentah langsung.', 'Konsultasikan komposisi pakan dengan ahli peternakan.']],
            ['sisa-sayuran', 'kompos-padat', 95, ['Pisahkan sisa sayuran dari plastik.', 'Cacah dan campurkan ke tumpukan kompos.', 'Jaga kelembapan dan aerasi.'], ['Hindari sayuran berminyak berlebihan.']],
            ['sisa-sayuran', 'pakan-ternak-fermentasi', 80, ['Pilih sayuran segar tanpa jamur dan tanpa bumbu.', 'Cacah dan campur dengan dedak.', 'Fermentasi 3-7 hari sebelum diberikan.'], ['Jangan berikan sayuran yang sudah membusuk.', 'Jangan memberi sampah mentah langsung ke hewan.', 'Sesuaikan dengan jenis ternak.']],
            ['sisa-sayuran', 'pupuk-organik-cair', 85, ['Cacah sisa sayuran.', 'Fermentasi dalam wadah tertutup dengan gula dan air.', 'Saring dan encerkan sebelum digunakan.'], ['Simpan di tempat sejuk dan tertutup.']],
            ['nasi-basi', 'kompos-padat', 85, ['Campur nasi basi dengan bahan kompos kering.', 'Aduk merata untuk mencegah bau.', 'Tutup tumpukan kompos.'], ['Hindari nasi bercampur lauk hewani dalam jumlah besar.']],
            ['nasi-basi', 'pakan-ternak-fermentasi', 60, ['Keringkan nasi basi hingga tidak lembek.', 'Campur dengan bahan pakan lain.', 'Fermentasi sebelum diberikan ke ternak.'], ['Pastikan nasi tidak berjamur.', 'Jangan berikan nasi basi langsung tanpa fermentasi.']],
            ['ampas-kopi', 'kompos-padat', 95, ['Campurkan ampas kopi dengan bahan kompos cokelat.', 'Aduk hingga merata.', 'Jaga kelembapan tumpukan.'], ['Gunakan ampas kopi tanpa campuran gula dan susu.']],
            ['ampas-kopi', 'pupuk-organik-cair', 80, ['Rendam ampas kopi dalam air.', 'Fermentasi 7-10 hari.', 'Saring dan encerkan sebelum digunakan.'], ['Gunakan dalam jumlah wajar agar tidak terlalu asam.']],
            ['daun-kering', 'kompos-padat', 95, ['Cacah daun kering untuk mempercepat pengomposan.', 'Campur dengan bahan hijau.', 'Aduk tumpukan secara berkala.'], ['Hindari daun kering yang terkena bahan kimia.']],
            ['cangkang-telur', 'kompos-padat', 90, ['Cuci dan keringkan cangkang telur.', 'Hancurkan menjadi serbuk.', 'Campurkan ke tumpukan kompos.'], ['Cuci cangkang agar tidak mengundang lalat.']],
            ['sisa-buah', 'kompos-padat', 95, ['Cacah sisa buah.', 'Campur dengan bahan kompos.', 'Tutup dan aduk berkala.'], ['Hindari buah berjamur.']],
            ['sisa-buah', 'pakan-ternak-fermentasi', 75, ['Gunakan sisa buah segar tanpa jamur.', 'Cacah dan ferm entasi bersama dedak.', 'Berikan sebagai campuran pakan.'], ['Jangan berikan buah mentah yang sudah membusuk.', 'Hindari buah yang terpapar pestisida.']],
            ['sisa-buah', 'eco-enzyme', 90, ['Cacah sisa buah.', 'Campur gula dan air 1:3:10.', 'Fermentasi 3 bulan.'], ['Gunakan wadah plastik dan buka tutup berkala.']],
            ['botol-plastik-pet', 'daur-ulang-plastik', 98, ['Kosongkan dan bilas botol.', 'Lepaskan tutup dan label.', 'Serahkan ke bank sampah atau fasilitas daur ulang.'], ['Jangan membakar plastik.']],
            ['gelas-plastik', 'daur-ulang-plastik', 95, ['Bersihkan gelas plastik.', 'Keringkan dan pilah berdasarkan jenis plastik.', 'Setorkan ke fasilitas daur ulang.'], ['Hindari plastik yang bercampur sisa makanan.']],
            ['kantong-plastik', 'daur-ulang-plastik', 85, ['Bersihkan kantong plastik.', 'Keringkan dan kumpulkan.', 'Serahkan ke fasilitas daur ulang atau gunakan kembali.'], ['Hindari membakar plastik.']],
            ['kaleng-aluminium', 'daur-ulang-logam', 98, ['Kosongkan dan bilas kaleng.', 'Ratakan kaleng jika aman.', 'Setorkan ke bank sampah.'], ['Hati-hati tepi kaleng yang tajam.']],
            ['kertas-hvs', 'daur-ulang-kertas', 95, ['Pastikan kertas kering dan bersih.', 'Pilah dari kertas berlapis plastik.', 'Setorkan ke bank sampah.'], ['Hindari kertas berjamur atau berminyak.']],
            ['kardus', 'daur-ulang-kertas', 98, ['Lipat kardus agar hemat ruang.', 'Pastikan kardus kering.', 'Setorkan ke bank sampah.'], ['Hindari kardus basah.']],
            ['botol-kaca', 'daur-ulang-kaca', 98, ['Bersihkan botol kaca.', 'Bungkus dengan aman jika mudah pecah.', 'Setorkan ke fasilitas daur ulang.'], ['Gunakan sarung tangan saat menangani kaca.']],
        ];

        foreach ($rules as [$typeSlug, $methodSlug, $suitability, $instructions, $warnings]) {
            $wasteType = WasteType::where('slug', $typeSlug)->first();
            $method = ProcessingMethod::where('slug', $methodSlug)->first();

            if (! $wasteType || ! $method) {
                continue;
            }

            WasteProcessingRule::updateOrCreate(
                [
                    'waste_type_id' => $wasteType->id,
                    'processing_method_id' => $method->id,
                ],
                [
                    'suitability' => $suitability,
                    'instructions' => $instructions,
                    'warnings' => $warnings,
                ]
            );
        }
    }
}
