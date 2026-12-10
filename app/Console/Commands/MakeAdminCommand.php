<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/**
 * Perintah Artisan untuk menjadikan akun tertentu sebagai admin.
 *
 * Contoh: php artisan inventory:make-admin admin@contoh.test
 */
class MakeAdminCommand extends Command
{
    protected $signature = 'inventory:make-admin
                            {email? : Email pengguna yang akan dijadikan admin}';

    protected $description = 'Menjadikan akun pengguna sebagai admin inventaris';

    public function handle(): int
    {
        $email = $this->argument('email') ?: $this->ask('Masukkan email pengguna');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $this->error("Pengguna dengan email {$email} tidak ditemukan. Daftarkan akun terlebih dahulu.");

            return self::FAILURE;
        }

        $user->update(['role' => User::ROLE_ADMIN]);

        $this->info("Berhasil! {$user->name} ({$user->email}) sekarang memiliki role admin.");

        return self::SUCCESS;
    }
}
