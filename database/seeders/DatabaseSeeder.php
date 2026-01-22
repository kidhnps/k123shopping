<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Yau',
            'email' => 'yau@k123.tw',
            'password' => Hash::make('111'),
            'role' => 'admin',
            'status' => true,
        ]);

        // Customer
        User::create([
            'name' => 'Test Customer',
            'email' => 'customer@k123shopping.com',
            'password' => Hash::make('111'),
            'role' => 'customer',
            'status' => true,
        ]);
        
        // Categories
        $electronics = Category::create(['name' => '3C電子']);
        $clothing = Category::create(['name' => '流行服飾']);
        
        // Products
        Product::create([
            'name' => '超強智慧型手機 X',
            'price' => 20999.00,
            'stock' => 50,
            'category_id' => $electronics->id,
            'description' => '擁有最新功能的旗艦級智慧型手機，拍照超清晰。',
            'status' => true,
            'image' => 'https://dummyimage.com/600x400/000/fff&text=SmartPhone+X', // Keep URL English mostly, or text part
        ]);
        
        Product::create([
            'name' => '酷炫純棉 T-Shirt',
            'price' => 899.00,
            'stock' => 100,
            'category_id' => $clothing->id,
            'description' => '舒適純棉材質，設計感十足，夏天必備。',
            'status' => true,
             'image' => 'https://dummyimage.com/600x400/000/fff&text=T-Shirt',
        ]);
    }
}
