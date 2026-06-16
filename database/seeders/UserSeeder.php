<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\UserAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rolePengurus = Role::where('nama_role', 'Pengurus Sekretariat')->first();

        UserAccount::create([
            'id_role' => $rolePengurus->id_role,
            'nama' => 'Pengurus Sekretariat',
            'email' => 'sekretariat@gmail.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567890',
            'alamat' => 'Banten',
            'status_akun' => 'aktif',
        ]);
    }
}