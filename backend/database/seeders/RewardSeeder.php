<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        $rewards = [
            [
                'name' => 'Kompos Organik Premium',
                'description' => 'Pupuk kompos dari sampah organik terpilih.',
                'cost' => 100,
                'stock' => 50,
                'icon' => 'eco',
                'is_active' => true,
            ],
            [
                'name' => 'Eco Enzyme Cleaner',
                'description' => 'Cairan pembersih dari fermentasi kulit buah.',
                'cost' => 150,
                'stock' => 30,
                'icon' => 'cleaning_services',
                'is_active' => true,
            ],
            [
                'name' => 'Pakan Ternak Fermentasi',
                'description' => 'Olahan sampah organik untuk pakan ternak.',
                'cost' => 120,
                'stock' => 40,
                'icon' => 'pets',
                'is_active' => true,
            ],
            [
                'name' => 'Bibit Tanaman',
                'description' => 'Satu bibit tanaman buah atau sayur pilihan.',
                'cost' => 80,
                'stock' => 60,
                'icon' => 'local_florist',
                'is_active' => true,
            ],
            [
                'name' => 'Tumbler Eco',
                'description' => 'Tumbler ramah lingkungan untuk mengurangi sampah plastik.',
                'cost' => 200,
                'stock' => 20,
                'icon' => 'local_cafe',
                'is_active' => true,
            ],
        ];

        foreach ($rewards as $reward) {
            Reward::updateOrCreate(['name' => $reward['name']], $reward);
        }
    }
}
