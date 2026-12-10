<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ContohSiswaSeeder extends Seeder
{
    public function run(): void
    {
        $nisn = '1234567890';

        DB::table('users')->updateOrInsert(
            ['username' => $nisn],
            [
                'nama' => 'Raka Pratama',
                'email' => 'raka.demo@pklconnect.test',
                'username' => $nisn,
                'password' => Hash::make('Siswa123!'),
                'role' => 'siswa',
                'status' => 'aktif',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $userId = DB::table('users')
            ->where('username', $nisn)
            ->value('id');

        DB::table('siswa')->updateOrInsert(
            ['user_id' => $userId],
            [
                'nisn' => $nisn,
                'kelas' => 'XII RPL 2',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'jenis_kelamin' => 'L',
                'alamat' => 'Mojokerto',
                'no_hp' => '081234567890',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
