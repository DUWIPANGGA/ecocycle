<?php

namespace Database\Seeders;

use App\Models\WasteCategory;
use App\Models\WasteType;
use Illuminate\Database\Seeder;

class WasteTypeSeeder extends Seeder
{
    public function run(): void
    {
        $wet = WasteCategory::where('slug', 'sampah-organik-basah')->firstOrFail();
        $dry = WasteCategory::where('slug', 'sampah-anorganik-kering')->firstOrFail();

        $types = [
            ['waste_category_id' => $wet->id, 'name' => 'Kulit Pisang', 'slug' => 'kulit-pisang', 'description' => 'Kulit buah pisang yang masih bersih dan tidak berjamur.'],
            ['waste_category_id' => $wet->id, 'name' => 'Sisa Sayuran', 'slug' => 'sisa-sayuran', 'description' => 'Potongan sayuran atau sayur layu yang belum membusuk.'],
            ['waste_category_id' => $wet->id, 'name' => 'Nasi Basi', 'slug' => 'nasi-basi', 'description' => 'Nasi sisa yang sudah tidak layak dikonsumsi manusia.'],
            ['waste_category_id' => $wet->id, 'name' => 'Ampas Kopi', 'slug' => 'ampas-kopi', 'description' => 'Ampas kopi setelah proses penyeduhan.'],
            ['waste_category_id' => $wet->id, 'name' => 'Daun Kering', 'slug' => 'daun-kering', 'description' => 'Daun kering dari pekarangan atau kebun.'],
            ['waste_category_id' => $wet->id, 'name' => 'Cangkang Telur', 'slug' => 'cangkang-telur', 'description' => 'Cangkang telur ayam yang sudah dibersihkan.'],
            ['waste_category_id' => $wet->id, 'name' => 'Sisa Buah', 'slug' => 'sisa-buah', 'description' => 'Sisa buah segar yang tidak berjamur.'],
            ['waste_category_id' => $dry->id, 'name' => 'Botol Plastik PET', 'slug' => 'botol-plastik-pet', 'description' => 'Botol minuman berbahan PET yang sudah dibersihkan.'],
            ['waste_category_id' => $dry->id, 'name' => 'Gelas Plastik', 'slug' => 'gelas-plastik', 'description' => 'Gelas plastik sekali pakai yang bersih.'],
            ['waste_category_id' => $dry->id, 'name' => 'Kaleng Aluminium', 'slug' => 'kaleng-aluminium', 'description' => 'Kaleng minuman berbahan aluminium.'],
            ['waste_category_id' => $dry->id, 'name' => 'Kertas HVS', 'slug' => 'kertas-hvs', 'description' => 'Kertas bekas pakai yang masih kering.'],
            ['waste_category_id' => $dry->id, 'name' => 'Kardus', 'slug' => 'kardus', 'description' => 'Kardus bekas kemasan yang kering dan bersih.'],
            ['waste_category_id' => $dry->id, 'name' => 'Kantong Plastik', 'slug' => 'kantong-plastik', 'description' => 'Kantong plastik bekas yang bersih dan tidak bercampur organik.'],
            ['waste_category_id' => $dry->id, 'name' => 'Botol Kaca', 'slug' => 'botol-kaca', 'description' => 'Botol kaca utuh yang tidak pecah.'],
        ];

        foreach ($types as $type) {
            WasteType::updateOrCreate(['slug' => $type['slug']], $type);
        }
    }
}
