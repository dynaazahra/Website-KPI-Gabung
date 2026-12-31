<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@nps.co.id';
        $user = User::where('email', $email)->first();
        $passwordBaru = null;

        if (!$user) {
            $user = new User(['email' => $email]);
            $passwordBaru = Str::password(16, symbols: false);
            $user->password = Hash::make($passwordBaru);
        }

        $user->fill(['name' => 'Administrator', 'role' => 'admin', 'unit_id' => null])->save();

        // Password acak, hanya ditampilkan sekali saat akun dibuat.
        $this->command->info("AKUN {$email} " . ($passwordBaru ?? '(password tidak diubah)'));
    }
}
