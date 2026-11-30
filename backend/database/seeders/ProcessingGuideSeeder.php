<?php

namespace Database\Seeders;

use App\Models\ProcessingGuide;
use App\Models\ProcessingMethod;
use Illuminate\Database\Seeder;

class ProcessingGuideSeeder extends Seeder
{
    public function run(): void
    {
        $guides = [
            [
                'method' => 'kompos-padat',
                'title' => 'Membuat Kompos Padat dari Sisa Organik',
                'description' => 'Panduan membuat kompos padat dari sisa sayuran, kulit buah, dan daun kering.',
                'steps' => [
                    'Siapkan wadah atau lubang kompos yang memiliki sirkulasi udara.',
                    'Lapisi dasar dengan bahan kering seperti daun atau sekam.',
                    'Masukkan sampah organik basah yang sudah dicacah.',
                    'Tambahkan bahan kering dan aduk hingga merata.',
                    'Jaga kelembapan seperti spons yang diperas.',
                    'Aduk kompos setiap 3-4 hari sekali.',
                    'Kompos siap digunakan setelah 4-8 minggu, ditandai bau tanah dan warna gelap.',
                ],
                'estimated_duration' => '4-8 minggu',
                'safety_notes' => [
                    'Gunakan sarung tangan dan masker saat mengaduk kompos.',
                    'Jangan memasukkan plastik, logam, atau bahan kimia ke tumpukan kompos.',
                    'Cuci tangan setelah selesai mengolah.',
                ],
            ],
            [
                'method' => 'pupuk-organik-cair',
                'title' => 'Fermentasi Pupuk Organik Cair',
                'description' => 'Membuat pupuk organik cair dari sisa sayuran dan buah melalui fermentasi sederhana.',
                'steps' => [
                    'Cacah sisa organik menjadi potongan kecil.',
                    'Masukkan ke dalam wadah plastik tertutup.',
                    'Tambahkan air dan sedikit gula sebagai sumber energi mikroba.',
                    'Tutup wadah dan letakkan di tempat sejuk.',
                    'Buka tutup setiap 2-3 hari untuk melepas gas.',
                    'Saring setelah 10-14 hari.',
                    'Encerkan larutan sebelum digunakan pada tanaman.',
                ],
                'estimated_duration' => '10-14 hari',
                'safety_notes' => [
                    'Simpan wadah jauh dari jangkauan anak-anak.',
                    'Gunakan masker saat membuka wadah fermentasi.',
                    'Encerkan sebelum digunakan agar tidak merusak tanaman.',
                ],
            ],
            [
                'method' => 'eco-enzyme',
                'title' => 'Membuat Eco Enzyme dari Kulit Buah',
                'description' => 'Fermentasi kulit buah dan sayuran menjadi cairan pembersih serbaguna.',
                'steps' => [
                    'Siapkan wadah plastik berukuran besar.',
                    'Masukkan gula merah atau molase, kulit buah, dan air dengan perbandingan 1:3:10.',
                    'Tutup wadah dan simpan di tempat sejuk.',
                    'Buka tutup setiap hari pada minggu pertama untuk melepas gas.',
                    'Fermentasi selama 3 bulan.',
                    'Saring cairan dan simpan dalam botol.',
                    'Gunakan cairan yang sudah diencerkan sesuai kebutuhan.',
                ],
                'estimated_duration' => '3 bulan',
                'safety_notes' => [
                    'Jangan menggunakan wadah kaca karena dapat pecah.',
                    'Buka tutup wadah secara berkala agar gas tidak menumpuk.',
                    'Bersihkan area fermentasi jika terjadi tumpahan.',
                ],
            ],
            [
                'method' => 'pakan-ternak-fermentasi',
                'title' => 'Pakan Ternak Fermentasi dari Sisa Sayur dan Buah',
                'description' => 'Mengolah sisa sayuran dan buah segar menjadi pakan ternak melalui fermentasi. Sampah mentah tidak boleh diberikan langsung tanpa diproses.',
                'steps' => [
                    'Pilah sisa sayuran dan buah yang masih segar, tidak berjamur, dan tidak bercampur daging.',
                    'Cuci bahan dan cacah menjadi bagian kecil.',
                    'Campurkan dengan dedak atau bahan pakan lain.',
                    'Tambahkan starter fermentasi sesuai petunjuk produk.',
                    'Masukkan campuran ke wadah tertutup dan fermentasi 3-7 hari.',
                    'Periksa aroma dan tekstur; pakan yang baik beraroma asam segar dan tidak berlendir.',
                    'Berikan sebagai campuran pakan, bukan pakan tunggal.',
                ],
                'estimated_duration' => '3-7 hari',
                'safety_notes' => [
                    'Jangan memberikan sampah mentah langsung ke hewan.',
                    'Hindari bahan berjamur, berbau busuk, atau bercampur daging.',
                    'Sesuaikan komposisi pakan dengan jenis dan kebutuhan ternak.',
                    'Konsultasikan dengan dokter hewan atau penyuluh peternakan untuk keamanan pakan.',
                ],
            ],
            [
                'method' => 'daur-ulang-plastik',
                'title' => 'Menyiapkan Plastik untuk Daur Ulang',
                'description' => 'Langkah memilah dan membersihkan plastik agar layak disetorkan ke fasilitas daur ulang.',
                'steps' => [
                    'Kosongkan dan bilas botol atau wadah plastik.',
                    'Lepaskan tutup dan label jika diminta fasilitas setempat.',
                    'Keringkan plastik di tempat terbuka.',
                    'Pilah berdasarkan jenis plastik (PET, HDPE, dan lainnya).',
                    'Ratakan botol jika memungkinkan untuk menghemat ruang.',
                    'Setorkan ke bank sampah atau fasilitas daur ulang.',
                ],
                'estimated_duration' => 'Sekali proses',
                'safety_notes' => [
                    'Jangan membakar plastik karena menghasilkan asap berbahaya.',
                    'Gunakan sarung tangan bila plastik kotor.',
                ],
            ],
            [
                'method' => 'daur-ulang-kertas',
                'title' => 'Menyiapkan Kertas dan Kardus untuk Daur Ulang',
                'description' => 'Panduan memilah kertas dan kardus agar tetap kering dan layak didaur ulang.',
                'steps' => [
                    'Pastikan kertas dan kardus dalam keadaan kering.',
                    'Pisahkan dari kertas berlapis plastik atau aluminium.',
                    'Lipat kardus agar lebih ringkas.',
                    'Ikat atau masukkan ke wadah terpisah.',
                    'Setorkan ke bank sampah atau pengepul.',
                ],
                'estimated_duration' => 'Sekali proses',
                'safety_notes' => [
                    'Jangan mencampur kertas berminyak atau berjamur.',
                    'Simpan di tempat kering agar tidak berjamur.',
                ],
            ],
            [
                'method' => 'daur-ulang-logam',
                'title' => 'Menyiapkan Kaleng Logam untuk Daur Ulang',
                'description' => 'Langkah aman mengumpulkan kaleng aluminium dan logam lainnya untuk didaur ulang.',
                'steps' => [
                    'Kosongkan dan bilas kaleng.',
                    'Keringkan kaleng sebelum dikumpulkan.',
                    'Hati-hati terhadap tepi kaleng yang tajam.',
                    'Kumpulkan dalam wadah terpisah dari sampah organik.',
                    'Setorkan ke bank sampah atau fasilitas daur ulang.',
                ],
                'estimated_duration' => 'Sekali proses',
                'safety_notes' => [
                    'Gunakan sarung tangan untuk melindungi tangan dari tepi tajam.',
                    'Jangan membakar kaleng bekas.',
                ],
            ],
            [
                'method' => 'daur-ulang-kaca',
                'title' => 'Menyiapkan Botol Kaca untuk Daur Ulang',
                'description' => 'Panduan mengelola botol kaca agar aman disetorkan ke fasilitas daur ulang.',
                'steps' => [
                    'Bersihkan botol kaca dari sisa isi.',
                    'Periksa apakah botol masih utuh atau pecah.',
                    'Bungkus botol yang mudah pecah dengan kertas atau kain.',
                    'Pisahkan dari sampah lain.',
                    'Setorkan ke fasilitas daur ulang resmi.',
                ],
                'estimated_duration' => 'Sekali proses',
                'safety_notes' => [
                    'Gunakan sarung tangan tebal saat menangani kaca.',
                    'Jangan mencampur pecahan kaca dengan sampah lain tanpa pengaman.',
                ],
            ],
        ];

        foreach ($guides as $guide) {
            $method = ProcessingMethod::where('slug', $guide['method'])->first();

            if (! $method) {
                continue;
            }

            ProcessingGuide::updateOrCreate(
                ['title' => $guide['title']],
                [
                    'processing_method_id' => $method->id,
                    'description' => $guide['description'],
                    'steps' => $guide['steps'],
                    'estimated_duration' => $guide['estimated_duration'],
                    'safety_notes' => $guide['safety_notes'],
                    'is_published' => true,
                ]
            );
        }
    }
}
