<?php

namespace Database\Seeders;

use App\Models\ItemCategory;
use Illuminate\Database\Seeder;

class ItemCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Electronics', 'Camera', 'Design', 'Books', 'Sports', 'Others'] as $name) {
            ItemCategory::firstOrCreate(['name' => $name]); // firstOrCreate: hanya dibuat kalau belum ada kategorinya
        }
    }
}