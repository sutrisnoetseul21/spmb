<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@haflaitsolution.my.id'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Spmb@2026'),
            ]
        );
    }
}
