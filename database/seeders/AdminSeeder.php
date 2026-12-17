<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::factory()->count(5)->create();

        Admin::updateOrCreate(
            ['email' => 'naufal@test.com'],
            [
                'nama' => 'Ahmad Naufal',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
