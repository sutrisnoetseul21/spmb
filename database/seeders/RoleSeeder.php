<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define roles based on request
        $roles = [
            'superadmin' => 'Superadmin',
            'admin_sekolah' => 'Admin Sekolah',
            'input_peserta' => 'Input Peserta',
        ];

        foreach ($roles as $key => $label) {
            Role::firstOrCreate(['name' => $key, 'guard_name' => 'web']);
        }

        // Pastikan ada satu superadmin untuk testing
        $user = User::where('email', 'admin@haflaitsolution.my.id')->first();
        if ($user) {
            $user->assignRole('superadmin');
        } else {
            $admin = User::create([
                'name' => 'Super Admin',
                'email' => 'admin@haflaitsolution.my.id',
                'password' => bcrypt('Spmb@2026'),
            ]);
            $admin->assignRole('superadmin');
        }
    }
}
