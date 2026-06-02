<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama'    => 'Ahmad Fauzan',
                'kelas'   => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'no_hp'   => '081234567890',
            ],
            [
                'nama'    => 'Rizky Pratama',
                'kelas'   => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'no_hp'   => '081234567891',
            ],
            [
                'nama'    => 'Dinda Putri',
                'kelas'   => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'no_hp'   => '081234567892',
            ],
        ];

        foreach ($data as $index => $item) {
            $email = $index === 0 ? 'user@tefa.sch.id' : strtolower(str_replace(' ', '', $item['nama'])) . '@tefa.sch.id';
            
            $user = User::create([
                'name'     => $item['nama'],
                'email'    => $email,
                'password' => Hash::make('user123'),
                'role'     => 'user',
            ]);

            $item['user_id'] = $user->id;
            Pengguna::create($item);
        }
    }
}
