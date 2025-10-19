<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dish;

class DishSeeder extends Seeder
{
    public function run(): void
    {
        Dish::create([
            'name' => 'بيتزا مارجريتا',
            'description' => 'بيتزا طازجة مع جبنة موزاريلا',
            'price' => 15,
            'image' => 'https://images.unsplash.com/photo-1606755962772-58c3d51c72a3',
            'category' => 'وجبات'
        ]);

        Dish::create([
            'name' => 'برجر كلاسيك',
            'description' => 'برجر لحم طازج مع خبز طازج',
            'price' => 12,
            'image' => 'https://images.unsplash.com/photo-1605475128740-0c8b3d4c4b26',
            'category' => 'وجبات'
        ]);

        Dish::create([
            'name' => 'مشروب غازي',
            'description' => 'مشروب بارد منعش',
            'price' => 3,
            'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092',
            'category' => 'مشروبات'
        ]);
    }
}
