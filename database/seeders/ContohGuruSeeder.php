<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ContohGuruSeeder extends Seeder
{
    public function run(): void
    {
        $nip = '1987654321';

        DB::table('users')->updateOrInsert(
            ['username' => $nip],
            [
                'nama' => 'Indah Tri Utami, S.Pd',
                'email' => 'indah.guru@pklconnect.test',
                'username' => $nip,
                'password' => Hash::make('Guru123!'),
                'role' => 'guru',
                'status' => 'aktif',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $userId = DB::table('users')
            ->where('username', $nip)
            ->value('id');

        DB::table('guru')->updateOrInsert(
            ['user_id' => $userId],
            [
                'nip' => $nip,
                'no_hp' => '081234567891',
                'alamat' => 'Mojokerto',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
