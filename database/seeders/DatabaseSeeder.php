<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Krs;
use App\Models\KrsMataKuliah;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@krs.ac.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Contoh operator
        User::create([
            'name'     => 'Operator Akademik',
            'email'    => 'operator@krs.ac.id',
            'password' => Hash::make('password'),
            'role'     => 'operator',
        ]);

        $dosen = [
            ['nip' => '198001001', 'nama' => 'Dr. Budi Santoso, M.Kom', 'email' => 'budi@kampus.ac.id', 'jabatan' => 'Lektor Kepala', 'is_pembimbing' => true],
            ['nip' => '198002002', 'nama' => 'Dr. Siti Rahayu, M.T', 'email' => 'siti@kampus.ac.id', 'jabatan' => 'Lektor', 'is_pembimbing' => true],
            ['nip' => '198503003', 'nama' => 'Ahmad Fauzi, M.Kom', 'email' => 'ahmad@kampus.ac.id', 'jabatan' => 'Asisten Ahli', 'is_pembimbing' => false],
            ['nip' => '199001004', 'nama' => 'Dewi Kurniawati, M.T', 'email' => 'dewi@kampus.ac.id', 'jabatan' => 'Asisten Ahli', 'is_pembimbing' => false],
            ['nip' => '198705005', 'nama' => 'Rizky Pratama, M.Sc', 'email' => 'rizky@kampus.ac.id', 'jabatan' => 'Lektor', 'is_pembimbing' => true],
        ];
        foreach ($dosen as $d) {
            Dosen::create($d);
        }

        // Tahun Akademik — 2024/2025 aktif
        TahunAkademik::create(['tahun' => '2023/2024', 'is_aktif' => false]);
        $taAktif = TahunAkademik::create(['tahun' => '2024/2025', 'is_aktif' => true]);

        $mataKuliah = [
            ['kode' => 'TI101', 'nama' => 'Pemrograman Dasar', 'sks' => 3, 'semester' => 1, 'dosen_id' => 3],
            ['kode' => 'TI102', 'nama' => 'Matematika Diskrit', 'sks' => 3, 'semester' => 1, 'dosen_id' => 2],
            ['kode' => 'TI103', 'nama' => 'Pengantar Teknologi Informasi', 'sks' => 2, 'semester' => 1, 'dosen_id' => 1],
            ['kode' => 'TI201', 'nama' => 'Algoritma & Struktur Data', 'sks' => 4, 'semester' => 2, 'dosen_id' => 3],
            ['kode' => 'TI202', 'nama' => 'Basis Data', 'sks' => 3, 'semester' => 2, 'dosen_id' => 4],
            ['kode' => 'TI203', 'nama' => 'Jaringan Komputer', 'sks' => 3, 'semester' => 2, 'dosen_id' => 5],
            ['kode' => 'TI301', 'nama' => 'Pemrograman Web', 'sks' => 3, 'semester' => 3, 'dosen_id' => 3],
            ['kode' => 'TI302', 'nama' => 'Sistem Operasi', 'sks' => 3, 'semester' => 3, 'dosen_id' => 4],
            ['kode' => 'TI401', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 4, 'semester' => 4, 'dosen_id' => 1],
            ['kode' => 'TI402', 'nama' => 'Kecerdasan Buatan', 'sks' => 3, 'semester' => 4, 'dosen_id' => 5],
        ];
        foreach ($mataKuliah as $mk) {
            MataKuliah::create($mk);
        }

        $mahasiswaData = [
            ['nim' => '2021001001', 'nama' => 'Andi Wijaya', 'email' => 'andi@student.ac.id', 'jurusan' => 'Teknik Informatika', 'angkatan' => 2021, 'dosen_pembimbing_id' => 1],
            ['nim' => '2021001002', 'nama' => 'Bela Sari', 'email' => 'bela@student.ac.id', 'jurusan' => 'Teknik Informatika', 'angkatan' => 2021, 'dosen_pembimbing_id' => 2],
            ['nim' => '2022001001', 'nama' => 'Candra Putra', 'email' => 'candra@student.ac.id', 'jurusan' => 'Sistem Informasi', 'angkatan' => 2022, 'dosen_pembimbing_id' => 5],
            ['nim' => '2022001002', 'nama' => 'Dina Permata', 'email' => 'dina@student.ac.id', 'jurusan' => 'Sistem Informasi', 'angkatan' => 2022, 'dosen_pembimbing_id' => 1],
            ['nim' => '2023001001', 'nama' => 'Eko Setiawan', 'email' => 'eko@student.ac.id', 'jurusan' => 'Teknik Informatika', 'angkatan' => 2023, 'dosen_pembimbing_id' => 2],
        ];
        foreach ($mahasiswaData as $m) {
            Mahasiswa::create($m);
        }

        // KRS contoh
        $krs1 = Krs::create(['mahasiswa_id' => 1, 'tahun_akademik_id' => $taAktif->id, 'semester' => 1, 'status' => 'Disetujui']);
        KrsMataKuliah::create(['krs_id' => $krs1->id, 'mata_kuliah_id' => 1, 'dosen_id' => 3]);
        KrsMataKuliah::create(['krs_id' => $krs1->id, 'mata_kuliah_id' => 2, 'dosen_id' => 2]);
        KrsMataKuliah::create(['krs_id' => $krs1->id, 'mata_kuliah_id' => 3, 'dosen_id' => 1]);

        $krs2 = Krs::create(['mahasiswa_id' => 2, 'tahun_akademik_id' => $taAktif->id, 'semester' => 3, 'status' => 'Diajukan']);
        KrsMataKuliah::create(['krs_id' => $krs2->id, 'mata_kuliah_id' => 7, 'dosen_id' => 3]);
        KrsMataKuliah::create(['krs_id' => $krs2->id, 'mata_kuliah_id' => 8, 'dosen_id' => 4]);
    }
}
