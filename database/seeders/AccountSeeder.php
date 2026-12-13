<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Membuat akun login untuk barbershop pilot dari config/pilot.php (.env).
 * Akun 'superadmin' -> role superadmin, 'owner' -> owner, lainnya (mis. 'kasir') -> kasir.
 *
 * Aman dijalankan berulang:
 * - akun yang emailnya belum ada akan dibuat;
 * - akun yang sudah ada hanya diperbarui namanya, dan passwordnya
 *   HANYA diganti jika password diisi di .env.
 */
class AccountSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('pilot.accounts', []) as $label => $account) {
            $email = trim((string) ($account['email'] ?? ''));

            if ($email === '') {
                $this->command?->warn("Akun [{$label}] dilewati: email belum diisi di .env.");
                continue;
            }

            $name = trim((string) ($account['name'] ?? '')) ?: Str::title($label);
            $password = (string) ($account['password'] ?? '');

            $role = match ($label) {
                'superadmin' => User::ROLE_SUPERADMIN,
                'owner' => User::ROLE_OWNER,
                default => User::ROLE_KASIR,
            };

            $user = User::where('email', $email)->first();

            if ($user) {
                $user->name = $name;
                $user->role = $role;

                if ($password !== '') {
                    $user->password = $password;
                }

                $user->save();
                $this->command?->info("Akun [{$label}] {$email} diperbarui"
                    . ($password !== '' ? ' (password diganti).' : ' (password tidak diubah).'));

                continue;
            }

            $generated = $password === '';
            if ($generated) {
                $password = Str::password(12, symbols: false);
            }

            User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password, // di-hash otomatis oleh cast 'hashed'
                'role' => $role,
            ])->forceFill(['email_verified_at' => now()])->save();

            $this->command?->info("Akun [{$label}] {$email} dibuat.");

            if ($generated) {
                $this->command?->warn("  Password: {$password}  <- catat sekarang, tidak akan ditampilkan lagi.");
            }
        }
    }
}
