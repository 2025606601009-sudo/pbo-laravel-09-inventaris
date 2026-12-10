<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Aplikasi ini tidak mengisi data contoh palsu. Setelah registrasi,
     * jadikan akun pertama sebagai admin dengan perintah:
     * php artisan inventory:make-admin alamat@email.test
     */
    public function run(): void
    {
        //
    }
}
