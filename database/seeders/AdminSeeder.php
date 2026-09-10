<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin AkuntanDit',
            'email' => 'admin@akuntandit.com',
            'phone' => '089617967899',
            'password' => 'yadit123',
            'role' => 'admin',
        ]);
    }
}
