<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TempatWisataSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $destinasi = [
            // --- 8 REKOMENDASI ---
            ['pemilik_id' => 1, 'nama_tempat' => 'Kawah Putih Ciwidey', 'kategori' => 'Alam', 'lokasi_kota' => 'Bandung', 'alamat_lengkap' => 'Jl. Raya Soreang Ciwidey', 'deskripsi' => 'Danau kawah...', 'harga_tiket_mulai' => 28000, 'rating_rata_rata' => 4.70, 'foto_utama' => 'kawah_putih.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 2, 'nama_tempat' => 'Museum Angkut', 'kategori' => 'Edukasi', 'lokasi_kota' => 'Batu', 'alamat_lengkap' => 'Jl. Terusan Sultan Agung No.2', 'deskripsi' => 'Museum transportasi...', 'harga_tiket_mulai' => 100000, 'rating_rata_rata' => 4.80, 'foto_utama' => 'museum_angkut.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 3, 'nama_tempat' => 'Candi Prambanan', 'kategori' => 'Budaya', 'lokasi_kota' => 'Sleman', 'alamat_lengkap' => 'Jl. Raya Solo - Yogyakarta', 'deskripsi' => 'Kompleks candi...', 'harga_tiket_mulai' => 50000, 'rating_rata_rata' => 4.85, 'foto_utama' => 'prambanan.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 1, 'nama_tempat' => 'Floating Market Lembang', 'kategori' => 'Kuliner', 'lokasi_kota' => 'Bandung', 'alamat_lengkap' => 'Jl. Grand Hotel No.33E', 'deskripsi' => 'Pusat kuliner...', 'harga_tiket_mulai' => 35000, 'rating_rata_rata' => 4.50, 'foto_utama' => 'floating_market.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 2, 'nama_tempat' => 'Jatim Park 3 (Dino Park)', 'kategori' => 'Buatan', 'lokasi_kota' => 'Batu', 'alamat_lengkap' => 'Jl. Ir. Soekarno No.144', 'deskripsi' => 'Taman rekreasi...', 'harga_tiket_mulai' => 110000, 'rating_rata_rata' => 4.60, 'foto_utama' => 'jatimpark3.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 3, 'nama_tempat' => 'Taman Nasional Komodo', 'kategori' => 'Alam', 'lokasi_kota' => 'Manggarai Barat', 'alamat_lengkap' => 'Kepulauan Komodo', 'deskripsi' => 'Habitat komodo...', 'harga_tiket_mulai' => 150000, 'rating_rata_rata' => 4.95, 'foto_utama' => 'komodo.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 1, 'nama_tempat' => 'Keraton Yogyakarta', 'kategori' => 'Budaya', 'lokasi_kota' => 'Yogyakarta', 'alamat_lengkap' => 'Jl. Rotowijayan Blok No. 1', 'deskripsi' => 'Istana kesultanan...', 'harga_tiket_mulai' => 15000, 'rating_rata_rata' => 4.75, 'foto_utama' => 'keraton_jogja.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 2, 'nama_tempat' => 'Planetarium Jakarta', 'kategori' => 'Edukasi', 'lokasi_kota' => 'Jakarta Pusat', 'alamat_lengkap' => 'Taman Ismail Marzuki', 'deskripsi' => 'Simulasi tata surya...', 'harga_tiket_mulai' => 12000, 'rating_rata_rata' => 4.65, 'foto_utama' => 'planetarium.jpg', 'created_at' => $now, 'updated_at' => $now],

            // --- 8 POPULER ---
            ['pemilik_id' => 3, 'nama_tempat' => 'Raja Ampat', 'kategori' => 'Alam', 'lokasi_kota' => 'Raja Ampat', 'alamat_lengkap' => 'Papua Barat', 'deskripsi' => 'Surga penyelam...', 'harga_tiket_mulai' => 500000, 'rating_rata_rata' => 5.00, 'foto_utama' => 'raja_ampat.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 1, 'nama_tempat' => 'Kawasan Kuliner Braga', 'kategori' => 'Kuliner', 'lokasi_kota' => 'Bandung', 'alamat_lengkap' => 'Jl. Braga, Bandung', 'deskripsi' => 'Jalanan bersejarah...', 'harga_tiket_mulai' => 0, 'rating_rata_rata' => 4.80, 'foto_utama' => 'braga_kuliner.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 2, 'nama_tempat' => 'Dunia Fantasi (Dufan)', 'kategori' => 'Buatan', 'lokasi_kota' => 'Jakarta Utara', 'alamat_lengkap' => 'Ancol', 'deskripsi' => 'Theme park...', 'harga_tiket_mulai' => 250000, 'rating_rata_rata' => 4.70, 'foto_utama' => 'dufan.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 3, 'nama_tempat' => 'Desa Wisata Penglipuran', 'kategori' => 'Budaya', 'lokasi_kota' => 'Bangli', 'alamat_lengkap' => 'Bali', 'deskripsi' => 'Desa terbersih...', 'harga_tiket_mulai' => 25000, 'rating_rata_rata' => 4.90, 'foto_utama' => 'penglipuran.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 1, 'nama_tempat' => 'Kebun Raya Bogor', 'kategori' => 'Edukasi', 'lokasi_kota' => 'Bogor', 'alamat_lengkap' => 'Jl. Ir. H. Juanda No.13', 'deskripsi' => 'Konservasi tumbuhan...', 'harga_tiket_mulai' => 16500, 'rating_rata_rata' => 4.60, 'foto_utama' => 'kebun_raya.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 2, 'nama_tempat' => 'Pantai Pandawa', 'kategori' => 'Alam', 'lokasi_kota' => 'Badung', 'alamat_lengkap' => 'Kutuh, Bali', 'deskripsi' => 'Tebing kapur...', 'harga_tiket_mulai' => 15000, 'rating_rata_rata' => 4.75, 'foto_utama' => 'pandawa.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 3, 'nama_tempat' => 'Trans Studio Bandung', 'kategori' => 'Buatan', 'lokasi_kota' => 'Bandung', 'alamat_lengkap' => 'Jl. Gatot Subroto No.289', 'deskripsi' => 'Indoor theme park...', 'harga_tiket_mulai' => 200000, 'rating_rata_rata' => 4.55, 'foto_utama' => 'trans_studio.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['pemilik_id' => 1, 'nama_tempat' => 'Pasar Sindu Night Market', 'kategori' => 'Kuliner', 'lokasi_kota' => 'Denpasar', 'alamat_lengkap' => 'Sanur, Bali', 'deskripsi' => 'Pusat jajanan...', 'harga_tiket_mulai' => 0, 'rating_rata_rata' => 4.65, 'foto_utama' => 'pasar_sindu.jpg', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('tempat_wisata')->insert($destinasi);
    }
}