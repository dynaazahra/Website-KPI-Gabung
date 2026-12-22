<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Unit;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class UnitUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $daftarUnit = Unit::orderBy('id')->get();

            if ($daftarUnit->isEmpty()) {
                throw new RuntimeException('Data unit tidak ditemukan.');
            }

            foreach ($daftarUnit as $unit) {
                $namaUnit = trim($unit->nama_unit);
                $email = Str::slug($namaUnit) . '@example.com';

                $user = User::where('unit_id', $unit->id)
                    ->where('role', 'unit')
                    ->first();

                if (!$user) {
                    $user = new User();
                }

                $emailDipakai = User::where('email', $email)
                    ->where('id', '<>', $user->id ?? 0)
                    ->exists();

                if ($emailDipakai) {
                    throw new RuntimeException(
                        "Email {$email} sudah digunakan akun lain."
                    );
                }

                $user->name = 'Unit ' . $namaUnit;
                $user->email = $email;
                $user->password = Hash::make('Unit12345!');
                $user->role = 'unit';
                $user->unit_id = $unit->id;
                $user->save();

                $this->command->info("Berhasil: {$namaUnit} - {$email}");
            }
        });

        $this->command->info('Semua akun unit berhasil diproses.');
    }
}
