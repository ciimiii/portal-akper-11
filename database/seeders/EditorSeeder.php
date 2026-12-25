<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class EditorSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('editor.email');
        $password = config('editor.password');
        $configured = is_string($email) && trim($email) !== ''
            && is_string($password) && $password !== '';

        if ($configured && $email === config('admin.email')) {
            throw new RuntimeException('EDITOR_EMAIL tidak boleh sama dengan ADMIN_EMAIL.');
        }

        User::query()->updateOrCreate(
            ['email' => $configured ? $email : 'editor@banuasehat.test'],
            [
                'name' => 'Editor Konten',
                'password' => Hash::make($configured ? $password : Str::random(32)),
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ],
        );

        if (! $configured) {
            $this->command?->warn(
                'EDITOR_EMAIL dan EDITOR_PASSWORD belum diisi di .env; akun editor contoh dibuat dengan kata sandi acak.',
            );
        }
    }
}
