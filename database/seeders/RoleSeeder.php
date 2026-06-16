<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'nama_role' => 'Pengurus Sekretariat',
            'deskripsi' => 'Administrator sistem yang memiliki hak akses untuk mengelola pengguna, kategori, dokumen, forum, dan pengelolaan sistem.',
        ]);

        Role::create([
            'nama_role' => 'Dewan Guru',
            'deskripsi' => 'Pengguna yang berperan sebagai otoritas keilmuan dan memiliki hak akses untuk memverifikasi pengetahuan.',
        ]);

        Role::create([
            'nama_role' => 'Pelatih Cabang',
            'deskripsi' => 'Pengguna yang berperan dalam pengelolaan dan pemanfaatan materi pengetahuan kepelatihan.',
        ]);
    }
}