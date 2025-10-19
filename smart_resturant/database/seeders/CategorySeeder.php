<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'المقبلات', 'description' => 'أشهى المقبلات الساخنة والباردة'],
            ['name' => 'الوجبات الرئيسية', 'description' => 'أطباق مميزة من اللحوم والدجاج'],
            ['name' => 'المشروبات', 'description' => 'عصائر ومشروبات غازية وطبيعية'],
            ['name' => 'الحلويات', 'description' => 'حلويات شرقية وغربية لذيذة'],
        ]);
    }
}
