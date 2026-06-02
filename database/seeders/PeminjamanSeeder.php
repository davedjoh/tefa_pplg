<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\Pengguna;
use App\Models\Peralatan;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID yang sudah ada
        $pengguna  = Pengguna::all();
        $peralatan = Peralatan::all();

        if ($pengguna->isEmpty() || $peralatan->isEmpty()) {
            return;
        }

        $data = [
            [
                'pengguna_id'    => $pengguna->where('nama', 'Ahmad Fauzan')->first()?->id ?? $pengguna[0]->id,
                'peralatan_id'   => $peralatan->where('nama_peralatan', 'Laptop Asus')->first()?->id ?? $peralatan[0]->id,
                'tanggal_pinjam' => '2025-05-20',
                'tanggal_kembali'=> '2025-05-22',
                'jumlah_pinjam'  => 2,
                'status'         => 'Dikembalikan',
            ],
            [
                'pengguna_id'    => $pengguna->where('nama', 'Rizky Pratama')->first()?->id ?? $pengguna[1 % $pengguna->count()]->id,
                'peralatan_id'   => $peralatan->where('nama_peralatan', 'Mouse Logitech')->first()?->id ?? $peralatan[1 % $peralatan->count()]->id,
                'tanggal_pinjam' => '2025-05-25',
                'tanggal_kembali'=> '2025-05-27',
                'jumlah_pinjam'  => 3,
                'status'         => 'Dikembalikan',
            ],
            [
                'pengguna_id'    => $pengguna->where('nama', 'Dinda Putri')->first()?->id ?? $pengguna[2 % $pengguna->count()]->id,
                'peralatan_id'   => $peralatan->where('nama_peralatan', 'Keyboard Mechanical')->first()?->id ?? $peralatan[2 % $peralatan->count()]->id,
                'tanggal_pinjam' => '2025-06-01',
                'tanggal_kembali'=> '2025-06-03',
                'jumlah_pinjam'  => 1,
                'status'         => 'Dipinjam',
            ],
            [
                'pengguna_id'    => $pengguna->where('nama', 'Ahmad Fauzan')->first()?->id ?? $pengguna[0]->id,
                'peralatan_id'   => $peralatan->where('nama_peralatan', 'Mouse Logitech')->first()?->id ?? $peralatan[1 % $peralatan->count()]->id,
                'tanggal_pinjam' => '2025-06-02',
                'tanggal_kembali'=> '2025-06-05',
                'jumlah_pinjam'  => 2,
                'status'         => 'Dipinjam',
            ],
            [
                'pengguna_id'    => $pengguna->where('nama', 'Rizky Pratama')->first()?->id ?? $pengguna[1 % $pengguna->count()]->id,
                'peralatan_id'   => $peralatan->where('nama_peralatan', 'Laptop Asus')->first()?->id ?? $peralatan[0]->id,
                'tanggal_pinjam' => '2025-05-15',
                'tanggal_kembali'=> '2025-05-17',
                'jumlah_pinjam'  => 1,
                'status'         => 'Dikembalikan',
            ],
        ];

        // Kurangi stok untuk yang masih Dipinjam
        foreach ($data as $row) {
            Peminjaman::create($row);
            if ($row['status'] === 'Dipinjam') {
                Peralatan::find($row['peralatan_id'])?->decrement('jumlah_stok', $row['jumlah_pinjam']);
            }
        }
    }
}
