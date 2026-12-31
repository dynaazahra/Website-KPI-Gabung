<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Mengisi database kosong di server: php artisan db:seed --class=DataAwalSeeder --force
 * Tidak melakukan apa pun bila sudah ada akun, supaya data yang sudah dipakai tidak berubah.
 */
class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        if (User::exists()) {
            $this->command->info('Data awal sudah ada, tidak ada yang diubah.');

            return;
        }

        $this->call([DatabaseSeeder::class, AdminUserSeeder::class, AssessmentPeriodSeeder::class]);

        foreach (['Catalogue', 'MPBJ', 'SMS', 'PPM', 'MKP', 'MPPE', 'ISK', 'PPB', 'APB', 'SO'] as $area) {
            foreach (range(1, 5) as $level) {
                $this->call("Database\\Seeders\\{$area}Level{$level}Seeder");
            }
        }
    }
}
