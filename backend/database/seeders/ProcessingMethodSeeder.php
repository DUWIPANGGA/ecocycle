<?php

namespace Database\Seeders;

use App\Models\ProcessingMethod;
use Illuminate\Database\Seeder;

class ProcessingMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Kompos Padat',
                'slug' => 'kompos-padat',
                'type' => 'fertilizer',
                'description' => 'Pengomposan sampah organik menjadi pupuk kompos padat melalui proses dekomposisi mikroorganisme.',
                'safety_information' => 'Gunakan sarung tangan dan masker. Jaga kelembapan tumpukan kompos dan hindari bahan berbahaya seperti plastik.',
            ],
            [
                'name' => 'Pupuk Organik Cair',
                'slug' => 'pupuk-organik-cair',
                'type' => 'fertilizer',
                'description' => 'Fermentasi sampah organik cair untuk menghasilkan pupuk organik cair yang kaya nutrisi.',
                'safety_information' => 'Simpan dalam wadah tertutup. Encerkan sebelum digunakan dan hindari kontak langsung dengan luka terbuka.',
            ],
            [
                'name' => 'Eco Enzyme',
                'slug' => 'eco-enzyme',
                'type' => 'recycling',
                'description' => 'Fermentasi kulit buah dan sayuran dengan gula dan air untuk menghasilkan cairan pembersih serbaguna.',
                'safety_information' => 'Gunakan wadah plastik, bukan kaca. Buka tutup wadah secara berkala untuk melepas gas fermentasi.',
            ],
            [
                'name' => 'Pakan Ternak Fermentasi',
                'slug' => 'pakan-ternak-fermentasi',
                'type' => 'animal_feed',
                'description' => 'Pengolahan sisa sayuran dan buah menjadi pakan ternak melalui proses fermentasi untuk meningkatkan daya cerna.',
                'safety_information' => 'Hanya gunakan bahan segar tanpa jamur, tidak bercampur daging, dan telah difermentasi. Konsultasikan takaran dengan penyuluh peternakan. Jangan memberikan sampah mentah langsung ke hewan.',
            ],
            [
                'name' => 'Daur Ulang Plastik',
                'slug' => 'daur-ulang-plastik',
                'type' => 'recycling',
                'description' => 'Pemilahan dan pengolahan plastik bekas menjadi bahan baku produk daur ulang.',
                'safety_information' => 'Bersihkan plastik dari sisa makanan dan hindari plastik yang tercemar bahan kimia.',
            ],
            [
                'name' => 'Daur Ulang Kertas',
                'slug' => 'daur-ulang-kertas',
                'type' => 'recycling',
                'description' => 'Pengolahan kertas dan kardus bekas menjadi kertas daur ulang atau produk kerajinan.',
                'safety_information' => 'Pastikan kertas kering dan tidak berjamur. Hindari kertas yang tercemar minyak atau bahan kimia.',
            ],
            [
                'name' => 'Daur Ulang Logam',
                'slug' => 'daur-ulang-logam',
                'type' => 'recycling',
                'description' => 'Pengumpulan dan peleburan logam bekas seperti kaleng aluminium menjadi bahan baku baru.',
                'safety_information' => 'Hati-hati terhadap tepi kaleng yang tajam. Serahkan peleburan kepada fasilitas daur ulang resmi.',
            ],
            [
                'name' => 'Daur Ulang Kaca',
                'slug' => 'daur-ulang-kaca',
                'type' => 'recycling',
                'description' => 'Pengolahan botol kaca menjadi bahan baku kaca baru melalui proses pembersihan dan peleburan.',
                'safety_information' => 'Tangani kaca dengan hati-hati agar tidak pecah. Gunakan sarung tangan tebal saat memindahkan botol kaca.',
            ],
        ];

        foreach ($methods as $method) {
            ProcessingMethod::updateOrCreate(['slug' => $method['slug']], $method);
        }
    }
}
