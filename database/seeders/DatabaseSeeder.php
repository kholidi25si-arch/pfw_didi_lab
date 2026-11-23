<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Data pelanggan dummy (100 baris) sengaja tidak ikut di sini;
     * jalankan terpisah: php artisan db:seed --class=CreatePelangganDummy
     */
    public function run(): void
    {
        $this->call([
            CreateFirstUser::class,
        ]);
    }
}
