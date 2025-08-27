<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'rekap_bayar_id' => 1, // Sesuaikan dengan data yang ada di tabel rekap_bayar
                'ruang_id' => 1, // Sesuaikan dengan data yang ada di tabel ruang
                'nama' => 'Admin User',
                'tempatlahir' => 'Jakarta',
                'tanggallahir' => '1980-01-01',
                'alamat' => 'Jl. Admin No. 1',
                'pekerjaan' => 'Admin',
                'notelp' => '08123456789',
                'email' => 'admin@example.com',
                'password' => Hash::make('12345678'), // Gunakan password yang aman
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}