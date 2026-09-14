<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'E-book Akuntansi Dasar',
            'slug' => 'e-book-akuntansi-dasar',
            'description' => 'Panduan dasar untuk memahami konsep akuntansi.',
            'price' => 19000,
            'type' => 'ebook',
            'image' => null,
        ]);

        Product::create([
            'name' => 'Online Course Basic',
            'slug' => 'online-course-basic',
            'description' => 'Kursus online dasar untuk mempelajari akuntansi.',
            'price' => 49900,
            'type' => 'course',
            'image' => null,
        ]);

        Product::create([
            'name' => 'Online Course Ultimate',
            'slug' => 'online-course-ultimate',
            'description' => 'Kursus online lengkap untuk mempelajari akuntansi.',
            'price' => 59900,
            'type' => 'course',
            'image' => null,
        ]);

        Product::create([
            'name' => 'Pembukuan Basic',
            'slug' => 'pembukuan-basic',
            'description' => 'Template pembukuan dasar untuk pencatatan keuangan.',
            'price' => 29900,
            'type' => 'template',
            'image' => null,
        ]);

        Product::create([
            'name' => 'Pembukuan Premium',
            'slug' => 'pembukuan-premium',
            'description' => 'Template pembukuan premium untuk pencatatan keuangan yang lebih lengkap.',
            'price' => 39900,
            'type' => 'template',
            'image' => null,
        ]);
    }
}