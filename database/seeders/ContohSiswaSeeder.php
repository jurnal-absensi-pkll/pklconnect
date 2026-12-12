<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ContohSiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // =====================================
            // 1. MEMBUAT GURU PEMBIMBING
            // =====================================

            $nip = '1987654321';

            DB::table('users')->updateOrInsert(
                ['username' => $nip],
                [
                    'nama' => 'Indah Tri Utami, S.Pd',
                    'email' => 'indah.guru@pklconnect.test',
                    'password' => Hash::make('Guru123!'),
                    'role' => 'guru',
                    'status' => 'aktif',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $guruUserId = DB::table('users')
                ->where('username', $nip)
                ->value('id');

            DB::table('guru')->updateOrInsert(
                ['user_id' => $guruUserId],
                [
                    'nip' => $nip,
                    'no_hp' => '081234567891',
                    'alamat' => 'Mojokerto',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $guruId = DB::table('guru')
                ->where('user_id', $guruUserId)
                ->value('id');


            // =====================================
            // 2. DATA PERUSAHAAN PKL
            // =====================================

            $perusahaan = [
                [
                    'nama' => 'PT Duta Asia Advertising',
                    'bidang' => 'Digital Marketing',
                    'alamat' => 'Mojokerto',
                    'pj' => 'Muhammad Agus Burhanuddin',
                    'hp' => '081234567801',
                ],
                [
                    'nama' => 'PT Teknologi Nusantara',
                    'bidang' => 'Teknologi Informasi',
                    'alamat' => 'Surabaya',
                    'pj' => 'Budi Santoso',
                    'hp' => '081234567802',
                ],
                [
                    'nama' => 'CV Kreatif Digital',
                    'bidang' => 'Desain dan Multimedia',
                    'alamat' => 'Mojokerto',
                    'pj' => 'Andi Wijaya',
                    'hp' => '081234567803',
                ],
            ];

            $dudiIds = [];

            foreach ($perusahaan as $index => $item) {
                $usernameDudi = 'dudi_demo_' . ($index + 1);

                DB::table('users')->updateOrInsert(
                    ['username' => $usernameDudi],
                    [
                        'nama' => $item['nama'],
                        'email' => $usernameDudi . '@pklconnect.test',
                        'password' => Hash::make('Dudi123!'),
                        'role' => 'dudi',
                        'status' => 'aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $dudiUserId = DB::table('users')
                    ->where('username', $usernameDudi)
                    ->value('id');

                DB::table('dudi')->updateOrInsert(
                    ['user_id' => $dudiUserId],
                    [
                        'nama_perusahaan' => $item['nama'],
                        'bidang_usaha' => $item['bidang'],
                        'alamat' => $item['alamat'],
                        'no_hp' => $item['hp'],
                        'penanggung_jawab' => $item['pj'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $dudiIds[] = DB::table('dudi')
                    ->where('user_id', $dudiUserId)
                    ->value('id');
            }


            // =====================================
            // 3. DATA SISWA
            // =====================================

            $daftarSiswa = [
                [
                    'nama' => 'Raka Pratama',
                    'nisn' => '1234567890',
                    'email' => 'raka.demo@pklconnect.test',
                    'kelas' => 'XII RPL 2',
                    'jk' => 'L',
                    'hp' => '081234567890',
                    'dudi' => 0,
                    'jurnal' => 28,
                    'hadir' => 'hadir',
                ],
                [
                    'nama' => 'Nadia Kusuma',
                    'nisn' => '1234567891',
                    'email' => 'nadia.demo@pklconnect.test',
                    'kelas' => 'XII RPL 2',
                    'jk' => 'P',
                    'hp' => '081234567892',
                    'dudi' => 1,
                    'jurnal' => 25,
                    'hadir' => 'hadir',
                ],
                [
                    'nama' => 'Dimas Saputra',
                    'nisn' => '1234567892',
                    'email' => 'dimas.demo@pklconnect.test',
                    'kelas' => 'XII RPL 2',
                    'jk' => 'L',
                    'hp' => '081234567893',
                    'dudi' => 2,
                    'jurnal' => 22,
                    'hadir' => 'izin',
                ],
                [
                    'nama' => 'Aulia Putri',
                    'nisn' => '1234567893',
                    'email' => 'aulia.demo@pklconnect.test',
                    'kelas' => 'XII RPL 2',
                    'jk' => 'P',
                    'hp' => '081234567894',
                    'dudi' => 0,
                    'jurnal' => 20,
                    'hadir' => 'hadir',
                ],
                [
                    'nama' => 'Fajar Nugroho',
                    'nisn' => '1234567894',
                    'email' => 'fajar.demo@pklconnect.test',
                    'kelas' => 'XII RPL 2',
                    'jk' => 'L',
                    'hp' => '081234567895',
                    'dudi' => 1,
                    'jurnal' => 18,
                    'hadir' => 'sakit',
                ],
                [
                    'nama' => 'Zahra Maulida',
                    'nisn' => '1234567895',
                    'email' => 'zahra.demo@pklconnect.test',
                    'kelas' => 'XII RPL 2',
                    'jk' => 'P',
                    'hp' => '081234567896',
                    'dudi' => 2,
                    'jurnal' => 15,
                    'hadir' => 'hadir',
                ],
            ];


            // =====================================
            // 4. MENYIMPAN SISWA DAN PENEMPATAN PKL
            // =====================================

            foreach ($daftarSiswa as $index => $item) {

                DB::table('users')->updateOrInsert(
                    ['username' => $item['nisn']],
                    [
                        'nama' => $item['nama'],
                        'email' => $item['email'],
                        'password' => Hash::make(
                            $item['nisn'] === '1234567890'
                                ? 'Siswa123!'
                                : 'Siswa123!'
                        ),
                        'role' => 'siswa',
                        'status' => 'aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $userId = DB::table('users')
                    ->where('username', $item['nisn'])
                    ->value('id');

                DB::table('siswa')->updateOrInsert(
                    ['user_id' => $userId],
                    [
                        'nisn' => $item['nisn'],
                        'kelas' => $item['kelas'],
                        'jurusan' => 'Rekayasa Perangkat Lunak',
                        'jenis_kelamin' => $item['jk'],
                        'alamat' => 'Mojokerto',
                        'no_hp' => $item['hp'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $siswaId = DB::table('siswa')
                    ->where('user_id', $userId)
                    ->value('id');

                DB::table('penempatan_pkl')->updateOrInsert(
                    ['siswa_id' => $siswaId],
                    [
                        'dudi_id' => $dudiIds[$item['dudi']],
                        'guru_id' => $guruId,
                        'tanggal_mulai' => now()->subDays(30)->toDateString(),
                        'tanggal_selesai' => now()->addDays(60)->toDateString(),
                        'status' => 'berjalan',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );


                // =====================================
                // 5. DATA ABSENSI HARI INI
                // =====================================

                DB::table('absensi')->updateOrInsert(
                    [
                        'siswa_id' => $siswaId,
                        'tanggal' => now()->toDateString(),
                    ],
                    [
                        'jam_masuk' => $item['hadir'] === 'hadir'
                            ? '07:00:00' : null,
                        'jam_pulang' => $item['hadir'] === 'hadir'
                            ? '15:00:00' : null,
                        'status' => $item['hadir'],
                        'keterangan' => $item['hadir'] === 'hadir'
                            ? 'Hadir'
                            : ucfirst($item['hadir']),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );


                // =====================================
                // 6. DATA JURNAL SISWA
                // =====================================

                for ($i = 1; $i <= $item['jurnal']; $i++) {

                    $tanggal = now()
                        ->subDays(($i - 1) % 30)
                        ->toDateString();

                    $statusJurnal = $i <= $item['jurnal'] - 3
                        ? 'disetujui'
                        : ($i === $item['jurnal']
                            ? 'menunggu_guru'
                            : 'dikirim');

                    DB::table('jurnal')->updateOrInsert(
                        [
                            'siswa_id' => $siswaId,
                            'tanggal' => $tanggal,
                            'judul' => 'Kegiatan PKL Hari Ke-' . $i,
                        ],
                        [
                            'kegiatan' => 'Melaksanakan kegiatan PKL dan mengerjakan tugas sesuai arahan pembimbing.',
                            'hasil' => 'Kegiatan telah dilaksanakan dan didokumentasikan.',
                            'status' => $statusJurnal,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                }
            }
        });

        $this->command->info('Data contoh PKLConnect berhasil dibuat!');
    }
}
