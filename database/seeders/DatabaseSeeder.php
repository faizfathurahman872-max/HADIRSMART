<?php

namespace Database\Seeders;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'guru@sihadir.sch.id'],
            [
                'name' => 'Guru Pengampu',
                'password' => Hash::make('password123'),
                'role' => 'guru',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@sihadir.sch.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'guru',
            ]
        );

        $kelasData = [
            ['nama_kelas' => 'X IPA 1', 'wali_kelas' => 'Dra. Siti Aminah, M.Pd.', 'tahun_ajaran' => '2026/2027'],
            ['nama_kelas' => 'X IPA 2', 'wali_kelas' => 'Ahmad Fauzi, S.Pd.', 'tahun_ajaran' => '2026/2027'],
            ['nama_kelas' => 'XI IPS 1', 'wali_kelas' => 'Rina Marlina, S.Pd.', 'tahun_ajaran' => '2026/2027'],
        ];

        $kelasModels = [];
        foreach ($kelasData as $k) {
            $kelasModels[$k['nama_kelas']] = Kelas::firstOrCreate(
                ['nama_kelas' => $k['nama_kelas']],
                $k
            );
        }

        $siswaData = [
            ['kelas' => 'X IPA 1', 'nis' => '2026101', 'nama_lengkap' => 'Ahmad Zaki Pratama', 'jenis_kelamin' => 'L', 'no_hp_wali' => '081234567801'],
            ['kelas' => 'X IPA 1', 'nis' => '2026102', 'nama_lengkap' => 'Aulia Rahmawati', 'jenis_kelamin' => 'P', 'no_hp_wali' => '081234567802'],
            ['kelas' => 'X IPA 1', 'nis' => '2026103', 'nama_lengkap' => 'Bima Sakti Nugraha', 'jenis_kelamin' => 'L', 'no_hp_wali' => '081234567803'],
            ['kelas' => 'X IPA 1', 'nis' => '2026104', 'nama_lengkap' => 'Citra Kirana Dewi', 'jenis_kelamin' => 'P', 'no_hp_wali' => '081234567804'],
            ['kelas' => 'X IPA 1', 'nis' => '2026105', 'nama_lengkap' => 'Dimas Anggara Putra', 'jenis_kelamin' => 'L', 'no_hp_wali' => '081234567805'],
            ['kelas' => 'X IPA 2', 'nis' => '2026201', 'nama_lengkap' => 'Galih Permana', 'jenis_kelamin' => 'L', 'no_hp_wali' => '081234567806'],
            ['kelas' => 'X IPA 2', 'nis' => '2026202', 'nama_lengkap' => 'Hana Safira', 'jenis_kelamin' => 'P', 'no_hp_wali' => '081234567807'],
            ['kelas' => 'X IPA 2', 'nis' => '2026203', 'nama_lengkap' => 'Ilham Ramadhan', 'jenis_kelamin' => 'L', 'no_hp_wali' => '081234567808'],
            ['kelas' => 'X IPA 2', 'nis' => '2026204', 'nama_lengkap' => 'Kartika Sari', 'jenis_kelamin' => 'P', 'no_hp_wali' => '081234567809'],
            ['kelas' => 'XI IPS 1', 'nis' => '2026301', 'nama_lengkap' => 'Muhammad Rizki', 'jenis_kelamin' => 'L', 'no_hp_wali' => '081234567810'],
            ['kelas' => 'XI IPS 1', 'nis' => '2026302', 'nama_lengkap' => 'Nabila Putri', 'jenis_kelamin' => 'P', 'no_hp_wali' => '081234567811'],
        ];

        $allSiswa = [];
        foreach ($siswaData as $s) {
            $kModel = $kelasModels[$s['kelas']];
            $allSiswa[] = Siswa::firstOrCreate(
                ['nis' => $s['nis']],
                [
                    'kelas_id' => $kModel->id,
                    'nama_lengkap' => $s['nama_lengkap'],
                    'jenis_kelamin' => $s['jenis_kelamin'],
                    'no_hp_wali' => $s['no_hp_wali'],
                ]
            );
        }

        $today = Carbon::today()->toDateString();
        foreach ($allSiswa as $index => $siswa) {
            $status = 'H';
            $ket = null;
            if ($index === 2) {
                $status = 'S';
                $ket = 'Demam';
            } elseif ($index === 7) {
                $status = 'I';
                $ket = 'Keperluan keluarga';
            }

            Kehadiran::updateOrCreate(
                ['siswa_id' => $siswa->id, 'tanggal' => $today],
                [
                    'kelas_id' => $siswa->kelas_id,
                    'status' => $status,
                    'keterangan' => $ket,
                ]
            );
        }
    }
}
