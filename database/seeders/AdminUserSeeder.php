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
        $email = 'admin@viznoemusic.com';
        $user = User::firstOrNew(['email' => $email]);
        if ($user->exists) {
            if (! $user->is_admin) {
                throw new \RuntimeException('Alamat admin sudah digunakan akun biasa.');
            }
            return;
        }

        $password = Str::password(20);
        $user->name = 'Administrator Viznoe Music';
        $user->password = Hash::make($password);
        $user->is_admin = true;
        $user->save();
        $this->command?->info("Login admin: {$email}\nKata sandi awal: {$password}");
    }
}
