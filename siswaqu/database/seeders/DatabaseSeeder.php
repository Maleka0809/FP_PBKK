<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@siswaqu.sch.id'],
            [
                'name' => 'Administrator SISWAQU',
                'password' => $password,
                'role' => 'admin',
            ]
        );

        // 2. Data Kelas
        $kelasX1 = Kelas::updateOrCreate(
            ['nama_kelas' => 'X IPA 1', 'tahun_ajaran' => '2026/2027']
        );
        $kelasX2 = Kelas::updateOrCreate(
            ['nama_kelas' => 'X IPA 2', 'tahun_ajaran' => '2026/2027']
        );
        $kelasXI1 = Kelas::updateOrCreate(
            ['nama_kelas' => 'XI IPA 1', 'tahun_ajaran' => '2026/2027']
        );
        Kelas::updateOrCreate(
            ['nama_kelas' => 'XII IPA 1', 'tahun_ajaran' => '2026/2027']
        );

        // 3. Data Guru & Akun Guru
        $guruData = [
            [
                'email' => 'budi.santoso@siswaqu.sch.id',
                'nip' => '198504122010011001',
                'nama' => 'Budi Santoso, S.Pd.',
                'jenis_kelamin' => 'L',
                'telepon' => '081234567801',
            ],
            [
                'email' => 'siti.aminah@siswaqu.sch.id',
                'nip' => '198809232012012002',
                'nama' => 'Siti Aminah, M.Pd.',
                'jenis_kelamin' => 'P',
                'telepon' => '081234567802',
            ],
            [
                'email' => 'ahmad.fauzi@siswaqu.sch.id',
                'nip' => '199103152015011003',
                'nama' => 'Ahmad Fauzi, S.Kom.',
                'jenis_kelamin' => 'L',
                'telepon' => '081234567803',
            ],
        ];

        $guruModels = [];
        foreach ($guruData as $g) {
            $user = User::updateOrCreate(
                ['email' => $g['email']],
                [
                    'name' => $g['nama'],
                    'password' => $password,
                    'role' => 'guru',
                ]
            );

            $guruModels[] = Guru::updateOrCreate(
                ['nip' => $g['nip']],
                [
                    'user_id' => $user->id,
                    'nama' => $g['nama'],
                    'jenis_kelamin' => $g['jenis_kelamin'],
                    'telepon' => $g['telepon'],
                ]
            );
        }

        // 4. Data Mata Pelajaran
        $mapelMtk = Mapel::updateOrCreate(
            ['kode_mapel' => 'MTK-10'],
            ['nama_mapel' => 'Matematika Wajib', 'guru_id' => $guruModels[0]->id]
        );
        $mapelFis = Mapel::updateOrCreate(
            ['kode_mapel' => 'FIS-10'],
            ['nama_mapel' => 'Fisika Dasar', 'guru_id' => $guruModels[0]->id]
        );
        $mapelBin = Mapel::updateOrCreate(
            ['kode_mapel' => 'BIN-10'],
            ['nama_mapel' => 'Bahasa Indonesia', 'guru_id' => $guruModels[1]->id]
        );
        $mapelBig = Mapel::updateOrCreate(
            ['kode_mapel' => 'BIG-10'],
            ['nama_mapel' => 'Bahasa Inggris', 'guru_id' => $guruModels[1]->id]
        );
        $mapelInf = Mapel::updateOrCreate(
            ['kode_mapel' => 'INF-10'],
            ['nama_mapel' => 'Informatika & Pemrograman', 'guru_id' => $guruModels[2]->id]
        );

        // 5. Data Siswa & Akun Siswa
        $siswaData = [
            [
                'email' => 'andi.pratama@siswaqu.sch.id',
                'nis' => '20261001',
                'nama' => 'Andi Pratama',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2010-05-14',
                'alamat' => 'Jl. Merdeka No. 12, Surabaya',
                'kelas_id' => $kelasX1->id,
            ],
            [
                'email' => 'dewi.lestari@siswaqu.sch.id',
                'nis' => '20261002',
                'nama' => 'Dewi Lestari',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2010-08-21',
                'alamat' => 'Jl. Diponegoro No. 45, Surabaya',
                'kelas_id' => $kelasX1->id,
            ],
            [
                'email' => 'rizky.ramadhan@siswaqu.sch.id',
                'nis' => '20261003',
                'nama' => 'Rizky Ramadhan',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2010-11-03',
                'alamat' => 'Jl. Ahmad Yani No. 88, Sidoarjo',
                'kelas_id' => $kelasX1->id,
            ],
            [
                'email' => 'putri.ayuningtyas@siswaqu.sch.id',
                'nis' => '20261004',
                'nama' => 'Putri Ayuningtyas',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2010-02-19',
                'alamat' => 'Jl. Pahlawan No. 7, Surabaya',
                'kelas_id' => $kelasX2->id,
            ],
            [
                'email' => 'fajar.nugroho@siswaqu.sch.id',
                'nis' => '20261005',
                'nama' => 'Fajar Nugroho',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2010-07-30',
                'alamat' => 'Jl. Raya Darmo No. 102, Surabaya',
                'kelas_id' => $kelasX2->id,
            ],
            [
                'email' => 'nadia.safitri@siswaqu.sch.id',
                'nis' => '20251001',
                'nama' => 'Nadia Safitri',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2009-09-12',
                'alamat' => 'Jl. Manyar Kertoarjo No. 31, Surabaya',
                'kelas_id' => $kelasXI1->id,
            ],
        ];

        $siswaModels = [];
        foreach ($siswaData as $s) {
            $user = User::updateOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['nama'],
                    'password' => $password,
                    'role' => 'siswa',
                ]
            );

            $siswaModels[] = Siswa::updateOrCreate(
                ['nis' => $s['nis']],
                [
                    'user_id' => $user->id,
                    'kelas_id' => $s['kelas_id'],
                    'nama' => $s['nama'],
                    'jenis_kelamin' => $s['jenis_kelamin'],
                    'tanggal_lahir' => $s['tanggal_lahir'],
                    'alamat' => $s['alamat'],
                ]
            );
        }

        // 6. Data Nilai Awal
        $sampleNilai = [
            [$siswaModels[0]->id, $mapelMtk->id, 88],
            [$siswaModels[0]->id, $mapelFis->id, 84],
            [$siswaModels[0]->id, $mapelBin->id, 90],
            [$siswaModels[0]->id, $mapelBig->id, 86],
            [$siswaModels[0]->id, $mapelInf->id, 94],

            [$siswaModels[1]->id, $mapelMtk->id, 92],
            [$siswaModels[1]->id, $mapelFis->id, 89],
            [$siswaModels[1]->id, $mapelBin->id, 95],
            [$siswaModels[1]->id, $mapelBig->id, 91],
            [$siswaModels[1]->id, $mapelInf->id, 88],

            [$siswaModels[2]->id, $mapelMtk->id, 76],
            [$siswaModels[2]->id, $mapelBin->id, 82],
            [$siswaModels[2]->id, $mapelInf->id, 85],

            [$siswaModels[3]->id, $mapelMtk->id, 85],
            [$siswaModels[3]->id, $mapelBig->id, 93],
            [$siswaModels[3]->id, $mapelInf->id, 89],

            [$siswaModels[4]->id, $mapelMtk->id, 79],
            [$siswaModels[4]->id, $mapelFis->id, 81],

            [$siswaModels[5]->id, $mapelBin->id, 87],
            [$siswaModels[5]->id, $mapelInf->id, 91],
        ];

        foreach ($sampleNilai as [$siswaId, $mapelId, $skor]) {
            Nilai::updateOrCreate(
                ['siswa_id' => $siswaId, 'mapel_id' => $mapelId],
                ['nilai' => $skor]
            );
        }
    }
}
