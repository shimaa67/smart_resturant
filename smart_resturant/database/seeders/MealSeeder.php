<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meal;

class MealSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Meal::insert([
            [
                'name' => 'بيتزا مارغريتا',
                'description' => 'بيتزا بالجبنة والطماطم الطازجة',
                'price' => 25.00,
                'category_id' => 2
            ],
            [
                'name' => 'شاورما دجاج',
                'description' => 'شاورما دجاج مع بطاطا ومخلل',
                'price' => 18.50,
                'category_id' => 2
            ],
            [
                'name' => 'عصير برتقال طبيعي',
                'description' => 'عصير فريش منعش',
                'price' => 10.00,
                'category_id' => 3
            ],
            [
                'name' => 'كنافة نابلسية',
                'description' => 'كنافة ساخنة مع الجبن والعسل',
                'price' => 15.00,
                'category_id' => 4
            ],
        ]);
    }
}
