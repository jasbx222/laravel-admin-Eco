<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // جلب بعض الأقسام موجودة في قاعدة البيانات
        $mobiles = Category::where('name', 'Mobiles')->first();
        $laptops = Category::where('name', 'Laptops')->first();
        $menClothing = Category::where('name', 'Men Clothing')->first();
        $furniture = Category::where('name', 'Furniture')->first();

        // إضافة منتجات وربطها بالأقسام
        Product::create([
            'name' => 'iPhone 15',
            'description' => 'Latest Apple smartphone',
            'price' => 1200,
            'category_id' => $mobiles->id,
            'image' => 'iphone15.jpg',
        ]);

        Product::create([
            'name' => 'MacBook Pro',
            'description' => 'Apple Laptop for professionals',
            'price' => 2500,
            'category_id' => $laptops->id,
            'image' => 'macbook.jpg',
        ]);

        Product::create([
            'name' => 'Men T-Shirt',
            'description' => '100% cotton t-shirt',
            'price' => 25,
            'category_id' => $menClothing->id,
            'image' => 'men_tshirt.jpg',
        ]);

        Product::create([
            'name' => 'Sofa Set',
            'description' => 'Comfortable 3-seater sofa',
            'price' => 600,
            'category_id' => $furniture->id,
            'image' => 'sofa.jpg',
        ]);
    }
}
