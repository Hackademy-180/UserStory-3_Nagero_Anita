<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $categories = [
            'Informatica',
            'Arredamento',
            'Sport',
            'Libri',
            'Giochi',
            'Auto',
            'Moto',
            'Immobili',
            'Abbigliamento',
            'Altro'
        ];
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
