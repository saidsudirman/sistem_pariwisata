<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Wisata Alam',
                'description' => 'Destinasi wisata yang menawarkan keindahan alam.'
            ],
            [
                'name' => 'Wisata Pantai',
                'description' => 'Destinasi wisata pantai dan pesisir.'
            ],
            [
                'name' => 'Wisata Budaya',
                'description' => 'Destinasi wisata yang menampilkan kebudayaan dan tradisi.'
            ],
            [
                'name' => 'Wisata Sejarah',
                'description' => 'Destinasi wisata yang memiliki nilai sejarah.'
            ],
            [
                'name' => 'Wisata Kuliner',
                'description' => 'Destinasi wisata yang menawarkan pengalaman kuliner.'
            ],
            [
                'name' => 'Wisata Religi',
                'description' => 'Destinasi wisata yang berkaitan dengan tempat keagamaan.'
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}