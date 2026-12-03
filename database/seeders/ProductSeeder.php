<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Черные кожаные ботинки
        $p1 = Product::create([
            'name' => 'Ботинки кожаные черные',
            'category' => 'Мужская',
            'subcategory' => 'Ботинки',
            'manufacturer' => 'Chudo',
            'image' => '/images/boot1.jpg',
            'composition' => 'Натуральная кожа',
            'description' => 'Классические черные ботинки на шнуровке.',
            'price' => 8990.00,
        ]);
        $p1->sizes()->createMany([
            ['size' => 40, 'quantity' => 5],
            ['size' => 41, 'quantity' => 2], // Мало
            ['size' => 42, 'quantity' => 10],
        ]);

        // 2. Коричневые ботинки
        $p2 = Product::create([
            'name' => 'Ботинки кожаные коричневые',
            'category' => 'Мужская',
            'subcategory' => 'Ботинки',
            'manufacturer' => 'Chudo',
            'image' => '/images/boot2.jpg',
            'composition' => 'Натуральная кожа',
            'description' => 'Стильные коричневые ботинки.',
            'price' => 9990.00,
        ]);
        $p2->sizes()->createMany([
            ['size' => 41, 'quantity' => 3], // Мало
            ['size' => 42, 'quantity' => 7],
        ]);

        // 3. Белые кроссовки
        $p3 = Product::create([
            'name' => 'Кроссовки белые спортивные',
            'category' => 'Мужская',
            'subcategory' => 'Кроссовки',
            'manufacturer' => 'Sport',
            'image' => '/images/sneaker1.jpg',
            'composition' => 'Текстиль, сетка',
            'description' => 'Легкие кроссовки для бега.',
            'price' => 5490.00,
        ]);
        $p3->sizes()->createMany([
            ['size' => 40, 'quantity' => 8],
            ['size' => 41, 'quantity' => 4],
            ['size' => 42, 'quantity' => 1], // Мало
        ]);

        // 4. Цветные кроссовки
        $p4 = Product::create([
            'name' => 'Кроссовки цветные',
            'category' => 'Женская',
            'subcategory' => 'Кроссовки',
            'manufacturer' => 'Sport',
            'image' => '/images/sneaker2.jpg',
            'composition' => 'Текстиль, кожа',
            'description' => 'Яркие кроссовки для активного отдыха.',
            'price' => 6490.00,
        ]);
        $p4->sizes()->createMany([
            ['size' => 37, 'quantity' => 6],
            ['size' => 38, 'quantity' => 2], // Мало
        ]);

        // 5. Классические туфли
        $p5 = Product::create([
            'name' => 'Туфли классические черные',
            'category' => 'Мужская',
            'subcategory' => 'Туфли',
            'manufacturer' => 'Elegance',
            'image' => '/images/classic1.jpg',
            'composition' => 'Натуральная кожа',
            'description' => 'Строгие туфли для офиса.',
            'price' => 11990.00,
        ]);
        $p5->sizes()->createMany([
            ['size' => 41, 'quantity' => 4],
            ['size' => 42, 'quantity' => 3], // Мало
        ]);

        // 6. Сандалии
        $p6 = Product::create([
            'name' => 'Сандалии женские',
            'category' => 'Женская',
            'subcategory' => 'Сандалии',
            'manufacturer' => 'Chudo',
            'image' => '/images/sandal1.jpg',
            'composition' => 'Кожа',
            'description' => 'Удобные сандалии для лета.',
            'price' => 3990.00,
        ]);
        $p6->sizes()->createMany([
            ['size' => 36, 'quantity' => 5],
            ['size' => 37, 'quantity' => 1], // Мало
        ]);

        // 7. Туфли на каблуке
        $p7 = Product::create([
            'name' => 'Туфли на каблуке белые',
            'category' => 'Женская',
            'subcategory' => 'Туфли',
            'manufacturer' => 'Elegance',
            'image' => '/images/heels1.jpg',
            'composition' => 'Кожа',
            'description' => 'Элегантные белые туфли.',
            'price' => 7990.00,
        ]);
        $p7->sizes()->createMany([
            ['size' => 36, 'quantity' => 3], // Мало
            ['size' => 37, 'quantity' => 6],
        ]);
    }
}