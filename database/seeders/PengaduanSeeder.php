<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PengaduanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('username', 'petugas')->first() ?: User::first();

        if ($user) {
            Pengaduan::create([
                'id_user' => $user->id,
                'judul' => 'Jalan Rusak di Area Komplek',
                'isi_laporan' => 'Jalan di depan kompleks perumahan sudah rusak parah dengan banyak lubang. Butuh perbaikan segera untuk keselamatan pengguna jalan.',
                'foto' => null,
                'status' => 'diproses',
                'tanggal_lapor' => now()->subDays(5),
            ]);

            Pengaduan::create([
                'id_user' => $user->id,
                'judul' => 'Lampu Jalan Mati',
                'isi_laporan' => 'Beberapa lampu jalan di Jalan Merdeka sudah mati selama seminggu. Perlu penggantian bola lampu dan perbaikan kabel.',
                'foto' => null,
                'status' => 'selesai',
                'tanggal_lapor' => now()->subDays(10),
            ]);

            Pengaduan::create([
                'id_user' => $user->id,
                'judul' => 'Saluran Air Tersumbat',
                'isi_laporan' => 'Saluran air di Jalan Soekarno Hatta tersumbat menyebabkan genangan air saat hujan. Butuh pembersihan dan pemeliharaan.',
                'foto' => null,
                'status' => 'pending',
                'tanggal_lapor' => now()->subDays(2),
            ]);

            Pengaduan::create([
                'id_user' => $user->id,
                'judul' => 'Tanda Lalu Lintas Hilang',
                'isi_laporan' => 'Rambu stop di persimpangan Jalan Ahmad Yani dan Jalan Gajah Mada hilang, menyebabkan risiko kecelakaan.',
                'foto' => null,
                'status' => 'selesai',
                'tanggal_lapor' => now()->subDays(15),
            ]);

            Pengaduan::create([
                'id_user' => $user->id,
                'judul' => 'Pohon Tumbang Menghalangi Jalan',
                'isi_laporan' => 'Pohon besar di tepi jalan tumbang dan menghalangi akses jalan raya. Memerlukan penanganan segera dan pencegahan serupa.',
                'foto' => null,
                'status' => 'ditolak',
                'tanggal_lapor' => now()->subDays(20),
            ]);
        }
    }
}
