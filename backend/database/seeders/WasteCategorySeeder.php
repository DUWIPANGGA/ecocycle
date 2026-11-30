<?php

namespace Database\Seeders;

use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class WasteCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sampah Organik Basah',
                'slug' => 'sampah-organik-basah',
                'type' => 'wet',
                'description' => 'Sampah organik yang mudah membusuk, seperti sisa makanan, kulit buah, sayuran, dan daun.',
                'icon' => 'eco',
                'is_active' => true,
            ],
            [
                'name' => 'Sampah Anorganik Kering',
                'slug' => 'sampah-anorganik-kering',
                'type' => 'dry',
                'description' => 'Sampah yang sulit terurai dan umumnya dapat didaur ulang, seperti plastik, kertas, logam, dan kaca.',
                'icon' => 'recycling',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            WasteCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
