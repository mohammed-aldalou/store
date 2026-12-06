<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'admin', 'password' => 'admin123']
        );

        $categories = [];
        foreach (['أحذية', 'ملابس', 'اكسسوارات', 'ساعات'] as $name) {
            $categories[$name] = Category::firstOrCreate(['name' => $name]);
        }

        $products = [
            ['منتج رقم 1', 'أحذية', 55, 110, 'وصف المنتج رقم 1'],
            ['منتج رقم 2', 'ملابس', 444, 33, 'وصف المنتج رقم 2'],
            ['منتج رقم 3', 'أحذية', 30, 50, 'وصف المنتج رقم 3'],
            ['منتج رقم 4', 'اكسسوارات', 25, 52, 'وصف المنتج رقم 4'],
            ['منتج رقم 5', 'ساعات', 45, 25, 'وصف المنتج رقم 5'],
            ['منتج رقم 6', 'اكسسوارات', 53, 58, 'وصف المنتج رقم 6'],
            ['منتج رقم 7', 'ملابس', 70, 40, 'وصف المنتج رقم 7'],
            ['منتج رقم 8', 'ساعات', 120, 15, 'وصف المنتج رقم 8'],
        ];

        foreach ($products as [$name, $category, $price, $quantity, $description]) {
            Product::firstOrCreate(
                ['name' => $name],
                [
                    'category_id' => $categories[$category]->id,
                    'price' => $price,
                    'quantity' => $quantity,
                    'description' => $description,
                ]
            );
        }
    }
}
