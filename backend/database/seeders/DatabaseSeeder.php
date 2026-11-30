<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            WasteCategorySeeder::class,
            WasteTypeSeeder::class,
            ProcessingMethodSeeder::class,
            WasteProcessingRuleSeeder::class,
            ProcessingGuideSeeder::class,
            RewardSeeder::class,
        ]);
    }
}
