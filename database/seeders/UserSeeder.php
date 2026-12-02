<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Create only the first Kecamatan administrator when credentials are
     * explicitly supplied in the server environment. Never seed demo users.
     */
    public function run(): void
    {
        $email = trim((string) env('GIRITONTRO_ADMIN_EMAIL', ''));
        $password = (string) env('GIRITONTRO_ADMIN_PASSWORD', '');
        $name = trim((string) env('GIRITONTRO_ADMIN_NAME', 'Administrator Kecamatan Giritontro'));

        if ($email === '' && $password === '') {
            $this->command?->warn('Admin belum dibuat. Atur GIRITONTRO_ADMIN_EMAIL dan GIRITONTRO_ADMIN_PASSWORD pada .env, lalu jalankan seeder kembali.');
            return;
        }

        if ($email === '' || strlen($password) < 12) {
            throw new RuntimeException('Isi GIRITONTRO_ADMIN_EMAIL dan GIRITONTRO_ADMIN_PASSWORD minimal 12 karakter sebelum membuat admin.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name !== '' ? $name : 'Administrator Kecamatan Giritontro',
                'password' => Hash::make($password),
                'role' => 'admin',
                'department_id' => null,
                'is_active' => true,
            ]
        );

        $this->command?->info('Akun administrator Kecamatan Giritontro berhasil disiapkan.');
    }
}
