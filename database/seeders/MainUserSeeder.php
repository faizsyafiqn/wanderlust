<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Administrator;
use App\Models\Wisatawan;
use App\Models\PemilikTempatWisata;

class MainUserSeeder extends Seeder {
    public function run(): void {

        //Data Administrator
        $admin = User::create([
            'name'          => 'Riska Dea Bakri',
            'email'         => 'riska@wanderlust.com',
            'password'      => Hash::make('123'),
            'peran'         => 'administrator',
        ]);

        Administrator::create([
            'id_user' => $admin->id_user,
            'jabatan' => 'Super Admin',
        ]);

        //Data Wisatawan
        $wisatawan = User::create([
            'name'          => 'Faiz Syafiq Nabily',
            'email'         => 'faiz@wanderlust.com',
            'password'      => Hash::make('123'),
            'peran'         => 'wisatawan',
        ]);

        Wisatawan::create([
            'id_user'           => $wisatawan->id_user,
            'tanggal_lahir'     => '2005-01-01',
            'jenis_kelamin'     => 'L',
            'alamat'            => 'Jl. Contoh Alamat No.123, Bandung',
            'usia'              => 20,
            'status_akun'       => 'aktif',
            'kota_asal'         => 'Bandung',
            'preferensi_wisata' => 'Pantai',
        ]);

        //Data Pemilik Tempat Wisata
        $pemilik = User::create([
            'name'          => 'M. Alnilam Lambda',
            'email'         => 'alnilam@gmail.com',
            'password'      => Hash::make('123'),
            'peran'         => 'pemilik',
        ]);

        PemilikTempatWisata::create([
            'id_user'           => $pemilik->id_user,
            'jabatan'           => 'Minister of Tourism',
            'nama_organisasi'   => 'KEMENPAREKRAF',
            'alamat_bisnis'     => 'Jl. Mulia Jaya Semesta No. 45, Bandung, West Java',
            'npwp'              => '12.345.678.9-123.000',
            'siu'               => 'SIU-2025-0001',
            'foto_organisasi'   => 'kemenparekraf.jpg',
            'status_akun'       => 'aktif',
            'catatan_revisi'    => null,
        ]);
    }
}