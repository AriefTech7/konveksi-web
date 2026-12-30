<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ResetAdminPassword extends Command
{
    protected $signature = 'app:reset-admin-password {email : Email address of the admin account}';

    protected $description = 'Set a new admin password using a hidden prompt.';

    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));
        $admin = User::query()->where('email', $email)->first();

        if (! $admin) {
            $this->error('Akun admin tidak ditemukan.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Kata sandi baru (minimal 12 karakter)');
        $confirmation = (string) $this->secret('Ulangi kata sandi baru');
        $validator = Validator::make([
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'password' => ['required', Password::min(12), 'confirmed'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first('password'));

            return self::FAILURE;
        }

        try {
            $admin->forceFill(['password' => $password])->save();
        } catch (QueryException) {
            $this->error('Kata sandi admin tidak dapat diperbarui.');

            return self::FAILURE;
        }

        $this->info('Kata sandi admin berhasil diperbarui.');

        return self::SUCCESS;
    }
}
